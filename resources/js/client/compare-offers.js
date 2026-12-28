(function () {
    'use strict';

    const ALLOWED_STATUSES = ['pending', 'accepted', 'rejected'];
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function textOrDash(val) {
        return val === null || val === undefined || val === '' ? '—' : String(val);
    }

    function normalizeOffers(requestItem) {
        const raw = Array.isArray(requestItem?.company_offers)
            ? requestItem.company_offers
            : Array.isArray(requestItem?.companyOffers)
                ? requestItem.companyOffers
                : [];

        return raw.filter((item) => item && item.company_id !== null && item.company_id !== undefined);
    }

    function resolveCompanyName(offer) {
        return (
            offer?.company?.name ||
            offer?.company?.company_name ||
            offer?.company_name ||
            `Company #${offer?.company_id ?? '—'}`
        );
    }

    function parseSelectionFromQuery() {
        const params = new URLSearchParams(window.location.search);
        const rawProjectId = (params.get('project_id') || '').trim();
        const rawProposals = (params.get('proposals') || '')
            .split(',')
            .map((v) => v.trim())
            .filter(Boolean);

        const hasDuplicates = new Set(rawProposals).size !== rawProposals.length;
        const allNumeric = rawProposals.every((id) => /^\d+$/.test(id));
        const projectValid = rawProjectId === '' || /^\d+$/.test(rawProjectId);

        return {
            rawProjectId,
            ids: rawProposals,
            hasDuplicates,
            syntaxValid: allNumeric && projectValid,
        };
    }

    document.addEventListener('DOMContentLoaded', () => {
        const workspace = document.getElementById('compareOffersWorkspace');
        if (!workspace) return;

        const endpoint = workspace.dataset.endpoint;
        const respondBase = workspace.dataset.respondBase;
        const offersUrl = workspace.dataset.offersUrl || '/client/proposals';

        const successBanner = document.getElementById('compareAlertSuccess');
        const errorBanner = document.getElementById('compareAlertError');

        const contextCard = document.getElementById('compareContextCard');
        const loadingEl = document.getElementById('compareLoadingState');
        const stateCard = document.getElementById('compareStateCard');
        const stateTitle = document.getElementById('compareStateTitle');
        const stateDesc = document.getElementById('compareStateDesc');
        const retryBtn = document.getElementById('compareRetryBtn');

        const matrixWrap = document.getElementById('compareMatrixWrap');
        const headerRow = document.getElementById('compareHeaderRow');
        const matrixBody = document.getElementById('compareMatrixBody');

        const confirmModal = document.getElementById('compareConfirmModal');
        const confirmTitle = document.getElementById('compareConfirmTitle');
        const confirmCopy = document.getElementById('compareConfirmCopy');
        const confirmWarning = document.getElementById('compareConfirmWarning');
        const confirmSubmitBtn = document.getElementById('submitCompareConfirmBtn');

        let pendingAction = null;
        let isMutating = false;

        function hideAlerts() {
            if (successBanner) successBanner.hidden = true;
            if (errorBanner) errorBanner.hidden = true;
        }

        function showAlert(el, message) {
            if (!el) return;
            el.textContent = message;
            el.hidden = false;
        }

        function showState(kind, message, showRetry = false) {
            loadingEl.hidden = true;
            matrixWrap.hidden = true;
            stateCard.hidden = false;
            retryBtn.hidden = !showRetry;

            if (kind === 'empty') {
                stateTitle.textContent = 'No Offers Selected';
                stateDesc.textContent = message || 'Select at least two company offers from the Offers page to compare them.';
            } else if (kind === 'single') {
                stateTitle.textContent = 'Only One Offer Selected';
                stateDesc.textContent = message || 'Select at least two company offers from the same project to compare them.';
            } else if (kind === 'invalid') {
                stateTitle.textContent = 'Invalid Selection';
                stateDesc.textContent = message || 'Selected offers could not be validated for comparison.';
            } else {
                stateTitle.textContent = 'Unable to Load Comparison';
                stateDesc.textContent = message || 'An error occurred while loading proposal data.';
            }
        }

        function openConfirm(offer, targetStatus) {
            if (!confirmModal || isMutating) return;
            pendingAction = { proposalId: offer.proposal_id, targetStatus };

            const isAccept = targetStatus === 'accepted';
            confirmTitle.textContent = isAccept ? 'Accept Offer' : 'Reject Offer';
            confirmCopy.textContent = isAccept
                ? `Accept "${textOrDash(offer.title)}" from ${resolveCompanyName(offer)}?`
                : `Reject "${textOrDash(offer.title)}" from ${resolveCompanyName(offer)}?`;
            confirmWarning.hidden = !isAccept;
            confirmSubmitBtn.className = `compare-btn ${isAccept ? 'compare-btn--primary' : 'compare-btn--danger'}`;
            confirmSubmitBtn.textContent = isAccept ? 'Accept Offer' : 'Reject Offer';
            confirmSubmitBtn.disabled = false;

            confirmModal.hidden = false;
            confirmSubmitBtn.focus();
        }

        function closeConfirm() {
            if (isMutating) return;
            pendingAction = null;
            if (confirmModal) confirmModal.hidden = true;
        }

        function renderMatrix(requestItem, offers) {
            const project = requestItem?.project || {};
            const projectId = requestItem?.project_id ?? project?.id ?? project?.project_id ?? '—';

            document.getElementById('contextProjectTitle').textContent = textOrDash(project?.title || requestItem?.title);
            document.getElementById('contextProjectId').textContent = String(projectId);
            document.getElementById('contextProjectStatus').textContent = textOrDash(requestItem?.status || project?.status);
            document.getElementById('contextPublishDate').textContent = textOrDash(requestItem?.publish_date || project?.publish_date);
            document.getElementById('contextSelectedCount').textContent = String(offers.length);
            contextCard.hidden = false;

            headerRow.innerHTML = '<th scope="col" class="compare-row-label">Criterion</th>';
            offers.forEach((offer, idx) => {
                const th = document.createElement('th');
                th.scope = 'col';
                th.textContent = `Offer ${idx + 1}`;
                headerRow.appendChild(th);
            });

            const rows = [
                { code: '01 // COMPANY', render: (o) => resolveCompanyName(o) },
                { code: '02 // OFFER TITLE', render: (o) => textOrDash(o.title) },
                { code: '03 // DESCRIPTION', render: (o) => textOrDash(o.description), isDesc: true },
                {
                    code: '04 // OFFERED PRICE',
                    render: (o) => (o.offered_price !== null && o.offered_price !== undefined ? String(o.offered_price) : '—'),
                    isPrice: true,
                },
                { code: '05 // EXECUTION DURATION', render: (o) => textOrDash(o.execution_duration) },
                { code: '06 // PUBLISH DATE', render: (o) => textOrDash(o.publish_date) },
                { code: '07 // STATUS', render: (o) => o.status, isStatus: true },
            ];

            matrixBody.innerHTML = '';

            rows.forEach((rowDef) => {
                const tr = document.createElement('tr');
                const labelTh = document.createElement('th');
                labelTh.scope = 'row';
                labelTh.className = 'compare-row-label';
                labelTh.textContent = rowDef.code;
                tr.appendChild(labelTh);

                offers.forEach((offer) => {
                    const td = document.createElement('td');
                    if (rowDef.isStatus) {
                        const st = ALLOWED_STATUSES.includes(offer.status) ? offer.status : 'pending';
                        const badge = document.createElement('span');
                        badge.className = `compare-badge compare-badge--${st}`;
                        badge.textContent = st;
                        td.appendChild(badge);
                    } else if (rowDef.isPrice) {
                        const span = document.createElement('span');
                        span.className = 'compare-price-value';
                        span.textContent = rowDef.render(offer);
                        td.appendChild(span);
                    } else if (rowDef.isDesc) {
                        const div = document.createElement('div');
                        div.className = 'compare-desc-text';
                        div.textContent = rowDef.render(offer);
                        td.appendChild(div);
                    } else {
                        td.textContent = rowDef.render(offer);
                    }
                    tr.appendChild(td);
                });

                matrixBody.appendChild(tr);
            });

            const actionTr = document.createElement('tr');
            const actionTh = document.createElement('th');
            actionTh.scope = 'row';
            actionTh.className = 'compare-row-label';
            actionTh.textContent = 'DECISION';
            actionTr.appendChild(actionTh);

            offers.forEach((offer) => {
                const td = document.createElement('td');
                if (offer.status === 'pending') {
                    const wrap = document.createElement('div');
                    wrap.className = 'compare-col-actions';

                    const acceptBtn = document.createElement('button');
                    acceptBtn.type = 'button';
                    acceptBtn.className = 'compare-btn compare-btn--primary';
                    acceptBtn.textContent = 'Accept Offer';
                    acceptBtn.disabled = isMutating;
                    acceptBtn.addEventListener('click', () => openConfirm(offer, 'accepted'));

                    const rejectBtn = document.createElement('button');
                    rejectBtn.type = 'button';
                    rejectBtn.className = 'compare-btn compare-btn--danger';
                    rejectBtn.textContent = 'Reject Offer';
                    rejectBtn.disabled = isMutating;
                    rejectBtn.addEventListener('click', () => openConfirm(offer, 'rejected'));

                    wrap.append(acceptBtn, rejectBtn);
                    td.appendChild(wrap);
                } else {
                    const badge = document.createElement('span');
                    const st = ALLOWED_STATUSES.includes(offer.status) ? offer.status : 'rejected';
                    badge.className = `compare-badge compare-badge--${st}`;
                    badge.textContent = st;
                    td.appendChild(badge);
                }
                actionTr.appendChild(td);
            });

            matrixBody.appendChild(actionTr);

            stateCard.hidden = true;
            loadingEl.hidden = true;
            matrixWrap.hidden = false;
        }

        async function loadAndValidate(preserveSuccess = false) {
            if (!preserveSuccess) hideAlerts();
            contextCard.hidden = true;
            stateCard.hidden = true;
            matrixWrap.hidden = true;
            loadingEl.hidden = false;

            const selection = parseSelectionFromQuery();

            if (selection.ids.length === 0) {
                showState('empty', 'Select at least two company offers from the Offers page to compare them.');
                return;
            }

            if (!selection.syntaxValid) {
                showState('invalid', 'Selection contains invalid proposal or project identifiers.');
                return;
            }

            if (selection.hasDuplicates) {
                showState('invalid', 'Duplicate offer IDs are not allowed in a comparison.');
                return;
            }

            if (selection.ids.length < 2) {
                showState('single', 'Only one offer was selected. Choose at least two offers from the same project.');
                return;
            }

            try {
                const res = await fetch(endpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const errMap = {
                        401: 'Session expired. Please sign in again.',
                        403: 'You are not authorized to compare these offers.',
                        404: 'Proposals endpoint was not found.',
                        500: 'Server error while loading offers.',
                    };
                    throw new Error(errMap[res.status] || data.message || 'Unable to load offers.');
                }

                const requests = Array.isArray(data?.requests) ? data.requests : [];
                const offerIndex = new Map();

                requests.forEach((req) => {
                    const reqProjId = String(req?.project_id ?? req?.project?.id ?? req?.project?.project_id ?? '');
                    normalizeOffers(req).forEach((offer) => {
                        offerIndex.set(String(offer.proposal_id), {
                            requestItem: req,
                            offer: { ...offer, project_id: offer.project_id ?? reqProjId },
                        });
                    });
                });

                const resolved = [];
                for (const id of selection.ids) {
                    const match = offerIndex.get(id);
                    if (!match) {
                        showState('invalid', 'One or more selected offers are missing or do not belong to your account.');
                        return;
                    }
                    resolved.push(match);
                }

                const projectIds = new Set(resolved.map((m) => String(m.offer.project_id)));
                if (projectIds.size !== 1) {
                    showState('invalid', 'Selected offers must belong to the same project.');
                    return;
                }

                const actualProjectId = Array.from(projectIds)[0];
                if (selection.rawProjectId && selection.rawProjectId !== actualProjectId) {
                    showState('invalid', 'Project identifier does not match the selected offers.');
                    return;
                }

                renderMatrix(
                    resolved[0].requestItem,
                    resolved.map((m) => m.offer)
                );
            } catch (err) {
                showState('error', err?.message || 'Unable to load comparison data.', true);
            }
        }

        confirmSubmitBtn?.addEventListener('click', async () => {
            if (!pendingAction || isMutating) return;
            const { proposalId, targetStatus } = pendingAction;

            isMutating = true;
            confirmSubmitBtn.disabled = true;
            hideAlerts();

            try {
                const res = await fetch(`${respondBase}/${encodeURIComponent(proposalId)}/respond`, {
                    method: 'PUT',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ status: targetStatus }),
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const statusMessages = {
                        409: 'This offer has already been processed.',
                        403: 'You are not authorized to respond to this offer.',
                        404: 'Offer not found.',
                        422: data.message || 'Invalid response status.',
                    };
                    showAlert(errorBanner, statusMessages[res.status] || data.message || 'Unable to update offer.');
                    isMutating = false;
                    closeConfirm();
                    return;
                }

                isMutating = false;
                closeConfirm();
                showAlert(
                    successBanner,
                    data.message ||
                        (targetStatus === 'accepted'
                            ? 'Offer accepted. Other pending offers for this project have been rejected.'
                            : 'Offer rejected.')
                );
                await loadAndValidate(true);
            } catch (_err) {
                isMutating = false;
                confirmSubmitBtn.disabled = false;
                showAlert(errorBanner, 'Network error while submitting response.');
            }
        });

        document.getElementById('clearSelectionBtn')?.addEventListener('click', () => {
            window.location.href = offersUrl;
        });

        retryBtn?.addEventListener('click', () => loadAndValidate(false));
        document.getElementById('closeCompareConfirmBtn')?.addEventListener('click', closeConfirm);
        document.getElementById('cancelCompareConfirmBtn')?.addEventListener('click', closeConfirm);
        confirmModal?.querySelector('[data-close-confirm]')?.addEventListener('click', closeConfirm);

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && confirmModal && !confirmModal.hidden) {
                closeConfirm();
            }
        });

        loadAndValidate(false);
    });
})();