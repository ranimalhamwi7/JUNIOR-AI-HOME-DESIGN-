(function () {
    'use strict';

    const ALLOWED_STATUSES = ['pending', 'accepted', 'rejected'];
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    function escapeText(value) {
        return value === null || value === undefined || value === '' ? '—' : String(value);
    }

    function normalizeOffers(requestItem) {
        const rawList = Array.isArray(requestItem?.company_offers)
            ? requestItem.company_offers
            : Array.isArray(requestItem?.companyOffers)
                ? requestItem.companyOffers
                : [];

        return rawList.filter((item) => item && item.company_id !== null && item.company_id !== undefined);
    }

    function resolveCompanyName(offer) {
        return (
            offer?.company?.name ||
            offer?.company?.company_name ||
            offer?.company_name ||
            `Company #${offer?.company_id ?? '—'}`
        );
    }

    function resolveProjectInfo(requestItem, offer) {
        const project = requestItem?.project || offer?.project || {};
        return {
            project_id: requestItem?.project_id ?? offer?.project_id ?? project?.id ?? project?.project_id ?? null,
            title: project?.title || requestItem?.title || 'Untitled Project',
            status: requestItem?.status || project?.status || '—',
            publish_date: requestItem?.publish_date || project?.publish_date || '—',
        };
    }

    document.addEventListener('DOMContentLoaded', () => {
        const workspace = document.getElementById('clientOffersWorkspace');
        if (!workspace) return;

        const endpoint = workspace.dataset.endpoint;
        const respondBase = workspace.dataset.respondBase;
        const compareUrl = workspace.dataset.compareUrl || '';

        const successBanner = document.getElementById('offersAlertSuccess');
        const errorBanner = document.getElementById('offersAlertError');
        const infoBanner = document.getElementById('offersAlertInfo');

        const loadingEl = document.getElementById('offersLoadingState');
        const gridEl = document.getElementById('offersCardsGrid');
        const emptyEl = document.getElementById('offersEmptyState');
        const emptyTitleEl = document.getElementById('offersEmptyTitle');
        const emptyDescEl = document.getElementById('offersEmptyDesc');
        const retryBtn = document.getElementById('offersRetryBtn');

        const projectSelect = document.getElementById('projectFilterSelect');
        const projectMetaEl = document.getElementById('selectedProjectMeta');
        const metaTitleEl = document.getElementById('metaProjectTitle');
        const metaStatusEl = document.getElementById('metaRequestStatus');
        const metaDateEl = document.getElementById('metaPublishDate');
        const metaIdEl = document.getElementById('metaProjectId');
        const filterSummaryEl = document.getElementById('offersFilterSummary');

        const compareCountEl = document.getElementById('compareSelectedCount');
        const compareBtn = document.getElementById('compareSelectedBtn');
        const refreshBtn = document.getElementById('offersRefreshBtn');

        const detailsModal = document.getElementById('offerDetailsModal');
        const confirmModal = document.getElementById('offerConfirmModal');
        const confirmTitleEl = document.getElementById('offerConfirmTitle');
        const confirmMessageEl = document.getElementById('offerConfirmMessage');
        const confirmWarningEl = document.getElementById('offerConfirmWarning');
        const confirmSubmitBtn = document.getElementById('submitOfferConfirmBtn');

        let requestsData = [];
        let allOffers = [];
        let selectedProjectId = 'all';
        let selectedForCompare = new Set();
        let compareProjectId = null;
        let pendingMutation = null;
        let isMutating = false;

        function hideAlerts() {
            [successBanner, errorBanner, infoBanner].forEach((el) => {
                if (el) el.hidden = true;
            });
        }

        function showBanner(el, message) {
            if (!el) return;
            el.textContent = message;
            el.hidden = false;
        }

        function updateStats(offers) {
            const total = offers.length;
            const pending = offers.filter((o) => o.status === 'pending').length;
            const accepted = offers.filter((o) => o.status === 'accepted').length;
            const rejected = offers.filter((o) => o.status === 'rejected').length;

            document.getElementById('statTotalOffers').textContent = String(total);
            document.getElementById('statPendingOffers').textContent = String(pending);
            document.getElementById('statAcceptedOffers').textContent = String(accepted);
            document.getElementById('statRejectedOffers').textContent = String(rejected);
        }

        function syncProjectSelect() {
            const prevValue = selectedProjectId;
            const map = new Map();

            requestsData.forEach((req) => {
                const info = resolveProjectInfo(req, null);
                if (info.project_id !== null && !map.has(String(info.project_id))) {
                    map.set(String(info.project_id), info);
                }
            });

            projectSelect.innerHTML = '<option value="all">All Projects</option>';
            map.forEach((info, id) => {
                const opt = document.createElement('option');
                opt.value = id;
                opt.textContent = `${info.title} (#${id})`;
                projectSelect.appendChild(opt);
            });

            selectedProjectId = map.has(prevValue) ? prevValue : 'all';
            projectSelect.value = selectedProjectId;
            projectSelect.disabled = map.size === 0;
        }

        function syncProjectMeta() {
            if (selectedProjectId === 'all') {
                projectMetaEl.hidden = true;
                return;
            }

            const req = requestsData.find((r) => String(resolveProjectInfo(r, null).project_id) === selectedProjectId);
            if (!req) {
                projectMetaEl.hidden = true;
                return;
            }

            const info = resolveProjectInfo(req, null);
            metaTitleEl.textContent = info.title;
            metaStatusEl.textContent = info.status;
            metaDateEl.textContent = escapeText(info.publish_date);
            metaIdEl.textContent = String(info.project_id);
            projectMetaEl.hidden = false;
        }

        function syncCompareButton() {
            const count = selectedForCompare.size;
            compareCountEl.textContent = `${count} selected`;
            compareBtn.disabled = count < 2 || !compareProjectId;
        }

        function openDetailsModal(offer) {
            if (!detailsModal) return;
            document.getElementById('offerDetailsCompany').textContent = resolveCompanyName(offer);
            document.getElementById('offerDetailsTitle').textContent = escapeText(offer.title);

            const statusBadge = document.getElementById('offerDetailsStatus');
            const st = ALLOWED_STATUSES.includes(offer.status) ? offer.status : 'pending';
            statusBadge.className = `offers-badge offers-badge--${st}`;
            statusBadge.textContent = st;

            document.getElementById('offerDetailsPrice').textContent =
                offer.offered_price !== null && offer.offered_price !== undefined ? String(offer.offered_price) : '—';
            document.getElementById('offerDetailsDuration').textContent = escapeText(offer.execution_duration);
            document.getElementById('offerDetailsDate').textContent = escapeText(offer.publish_date);
            document.getElementById('offerDetailsDescription').textContent = escapeText(offer.description);

            detailsModal.hidden = false;
            document.getElementById('closeOfferDetailsBtn')?.focus();
        }

        function closeDetailsModal() {
            if (detailsModal) detailsModal.hidden = true;
        }

        function openConfirmModal(offer, targetStatus) {
            if (!confirmModal || isMutating) return;
            pendingMutation = { proposalId: offer.proposal_id, targetStatus };

            const isAccept = targetStatus === 'accepted';
            confirmTitleEl.textContent = isAccept ? 'Accept Offer' : 'Reject Offer';
            confirmMessageEl.textContent = isAccept
                ? `Accept "${escapeText(offer.title)}" from ${resolveCompanyName(offer)}?`
                : `Reject "${escapeText(offer.title)}" from ${resolveCompanyName(offer)}?`;
            confirmWarningEl.hidden = !isAccept;
            confirmSubmitBtn.className = `offers-btn ${isAccept ? 'offers-btn--primary' : 'offers-btn--danger'}`;
            confirmSubmitBtn.textContent = isAccept ? 'Accept Offer' : 'Reject Offer';
            confirmSubmitBtn.disabled = false;

            confirmModal.hidden = false;
            confirmSubmitBtn.focus();
        }

        function closeConfirmModal() {
            if (isMutating) return;
            pendingMutation = null;
            if (confirmModal) confirmModal.hidden = true;
        }

        function renderOffers() {
            syncProjectMeta();

            const filtered = selectedProjectId === 'all'
                ? allOffers
                : allOffers.filter((o) => String(o.project_id) === selectedProjectId);

            filterSummaryEl.textContent = `Showing ${filtered.length} of ${allOffers.length} company offers.`;

            gridEl.innerHTML = '';

            if (filtered.length === 0) {
                gridEl.hidden = true;
                emptyEl.hidden = false;
                retryBtn.hidden = true;

                if (requestsData.length === 0) {
                    emptyTitleEl.textContent = 'No Offers Yet';
                    emptyDescEl.textContent =
                        'Company offers will appear here once you publish a project request and companies submit their proposals.';
                } else {
                    emptyTitleEl.textContent = 'No Matching Offers';
                    emptyDescEl.textContent =
                        'No company offers match the selected project filter.';
                }
                return;
            }

            emptyEl.hidden = true;
            gridEl.hidden = false;

            filtered.forEach((offer) => {
                const st = ALLOWED_STATUSES.includes(offer.status) ? offer.status : 'pending';
                const card = document.createElement('article');
                card.className = 'offers-card';

                const top = document.createElement('div');
                top.className = 'offers-card-top';

                const headings = document.createElement('div');
                const companyEl = document.createElement('div');
                companyEl.className = 'offers-company';
                companyEl.textContent = resolveCompanyName(offer);

                const titleEl = document.createElement('h3');
                titleEl.className = 'offers-title';
                titleEl.textContent = escapeText(offer.title);

                headings.append(companyEl, titleEl);

                const badge = document.createElement('span');
                badge.className = `offers-badge offers-badge--${st}`;
                badge.textContent = st;

                top.append(headings, badge);

                const descEl = document.createElement('p');
                descEl.className = 'offers-desc';
                descEl.textContent = escapeText(offer.description);

                const metrics = document.createElement('div');
                metrics.className = 'offers-metrics';

                const metricDefs = [
                    ['Offered Price', offer.offered_price !== null && offer.offered_price !== undefined ? String(offer.offered_price) : '—'],
                    ['Execution Duration', escapeText(offer.execution_duration)],
                    ['Publish Date', escapeText(offer.publish_date)],
                ];

                metricDefs.forEach(([label, val]) => {
                    const box = document.createElement('div');
                    const lbl = document.createElement('span');
                    lbl.className = 'offers-metric-label';
                    lbl.textContent = label;
                    const value = document.createElement('strong');
                    value.className = 'offers-metric-value';
                    value.textContent = val;
                    box.append(lbl, value);
                    metrics.appendChild(box);
                });

                const footer = document.createElement('div');
                footer.className = 'offers-card-footer';

                const actions = document.createElement('div');
                actions.className = 'offers-card-actions';

                const detailsBtn = document.createElement('button');
                detailsBtn.type = 'button';
                detailsBtn.className = 'offers-btn offers-btn--secondary';
                detailsBtn.textContent = 'View Details';
                detailsBtn.addEventListener('click', () => openDetailsModal(offer));
                actions.appendChild(detailsBtn);

                if (st === 'pending') {
                    const acceptBtn = document.createElement('button');
                    acceptBtn.type = 'button';
                    acceptBtn.className = 'offers-btn offers-btn--primary';
                    acceptBtn.textContent = 'Accept Offer';
                    acceptBtn.disabled = isMutating;
                    acceptBtn.addEventListener('click', () => openConfirmModal(offer, 'accepted'));

                    const rejectBtn = document.createElement('button');
                    rejectBtn.type = 'button';
                    rejectBtn.className = 'offers-btn offers-btn--danger';
                    rejectBtn.textContent = 'Reject Offer';
                    rejectBtn.disabled = isMutating;
                    rejectBtn.addEventListener('click', () => openConfirmModal(offer, 'rejected'));

                    actions.append(acceptBtn, rejectBtn);

                    const checkLabel = document.createElement('label');
                    checkLabel.className = 'offers-compare-check';
                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.checked = selectedForCompare.has(offer.proposal_id);
                    checkbox.disabled = isMutating;
                    checkbox.addEventListener('change', () => {
                        const offerProj = String(offer.project_id);
                        if (checkbox.checked) {
                            if (compareProjectId && compareProjectId !== offerProj) {
                                selectedForCompare.clear();
                                showBanner(infoBanner, 'Comparison selection was reset to keep offers within the same project.');
                            }
                            compareProjectId = offerProj;
                            selectedForCompare.add(offer.proposal_id);
                        } else {
                            selectedForCompare.delete(offer.proposal_id);
                            if (selectedForCompare.size === 0) compareProjectId = null;
                        }
                        syncCompareButton();
                        renderOffers();
                    });

                    const checkText = document.createElement('span');
                    checkText.textContent = 'Select for Comparison';
                    checkLabel.append(checkbox, checkText);
                    footer.append(actions, checkLabel);
                } else {
                    footer.appendChild(actions);
                }

                card.append(top, descEl, metrics, footer);
                gridEl.appendChild(card);
            });
        }

        async function loadProposals(preserveBanner = false) {
            if (!endpoint) return;
            if (!preserveBanner) hideAlerts();

            loadingEl.hidden = false;
            gridEl.hidden = true;
            emptyEl.hidden = true;
            refreshBtn.disabled = true;

            try {
                const res = await fetch(endpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                });

                const data = await res.json().catch(() => ({}));

                if (!res.ok) {
                    const messages = {
                        401: 'Your session expired. Please sign in again.',
                        403: 'You do not have permission to view these offers.',
                        404: 'Offers endpoint was not found.',
                        500: 'Server error while loading offers.',
                    };
                    throw new Error(messages[res.status] || data.message || 'Unable to load offers.');
                }

                requestsData = Array.isArray(data?.requests) ? data.requests : [];
                allOffers = [];

                requestsData.forEach((req) => {
                    const info = resolveProjectInfo(req, null);
                    normalizeOffers(req).forEach((offer) => {
                        allOffers.push({
                            ...offer,
                            project_id: offer.project_id ?? info.project_id,
                            project: req.project || offer.project,
                        });
                    });
                });

                const validIds = new Set(allOffers.map((o) => o.proposal_id));
                selectedForCompare.forEach((id) => {
                    if (!validIds.has(id)) selectedForCompare.delete(id);
                });
                if (selectedForCompare.size === 0) compareProjectId = null;

                updateStats(allOffers);
                syncProjectSelect();
                syncCompareButton();
                renderOffers();
            } catch (err) {
                gridEl.hidden = true;
                emptyEl.hidden = false;
                emptyTitleEl.textContent = 'Unable to Load Offers';
                emptyDescEl.textContent = err?.message || 'Network error while fetching offers.';
                retryBtn.hidden = false;
                showBanner(errorBanner, err?.message || 'Unable to load offers.');
            } finally {
                loadingEl.hidden = true;
                refreshBtn.disabled = false;
            }
        }

        confirmSubmitBtn?.addEventListener('click', async () => {
            if (!pendingMutation || isMutating) return;
            const { proposalId, targetStatus } = pendingMutation;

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
                    showBanner(errorBanner, statusMessages[res.status] || data.message || 'Unable to update offer.');
                    isMutating = false;
                    closeConfirmModal();
                    return;
                }

                isMutating = false;
                closeConfirmModal();
                showBanner(
                    successBanner,
                    data.message ||
                        (targetStatus === 'accepted'
                            ? 'Offer accepted. Other pending offers for this project have been updated.'
                            : 'Offer rejected.')
                );
                await loadProposals(true);
            } catch (_err) {
                isMutating = false;
                confirmSubmitBtn.disabled = false;
                showBanner(errorBanner, 'Network error while submitting response.');
            }
        });

        compareBtn?.addEventListener('click', () => {
            if (selectedForCompare.size < 2 || !compareProjectId) return;
            const ids = Array.from(selectedForCompare).join(',');
            if (compareUrl) {
                const sep = compareUrl.includes('?') ? '&' : '?';
                window.location.href = `${compareUrl}${sep}project_id=${encodeURIComponent(compareProjectId)}&proposals=${encodeURIComponent(ids)}`;
                return;
            }
            showBanner(infoBanner, `Ready to compare proposals [${ids}] for project #${compareProjectId}.`);
        });

        projectSelect?.addEventListener('change', () => {
            selectedProjectId = projectSelect.value;
            renderOffers();
        });

        refreshBtn?.addEventListener('click', () => loadProposals(false));
        retryBtn?.addEventListener('click', () => loadProposals(false));

        document.getElementById('closeOfferDetailsBtn')?.addEventListener('click', closeDetailsModal);
        document.getElementById('dismissOfferDetailsBtn')?.addEventListener('click', closeDetailsModal);
        detailsModal?.querySelector('[data-close-details]')?.addEventListener('click', closeDetailsModal);

        document.getElementById('closeOfferConfirmBtn')?.addEventListener('click', closeConfirmModal);
        document.getElementById('cancelOfferConfirmBtn')?.addEventListener('click', closeConfirmModal);
        confirmModal?.querySelector('[data-close-confirm]')?.addEventListener('click', closeConfirmModal);

        document.addEventListener('keydown', (e) => {
            if (e.key !== 'Escape') return;
            if (confirmModal && !confirmModal.hidden) {
                closeConfirmModal();
                return;
            }
            if (detailsModal && !detailsModal.hidden) {
                closeDetailsModal();
            }
        });

        loadProposals(false);
    });
})();