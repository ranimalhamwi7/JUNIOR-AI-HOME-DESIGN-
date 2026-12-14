<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Cost Estimation | ARCHORA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #F8F7F3;
            --white: #FFFFFF;
            --navy: #303346;
            --taupe: #A88C7E;
            --muted: #82796F;
            --border: #E5E0D8;
            --green: #52765B;
        }

        body {
            background: var(--bg);
            color: var(--navy);
            font-family: 'DM Sans', sans-serif;
        }

        /* Navigation */

        .navbar {
            min-height: 100px;
            padding: 20px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            background: var(--bg);
        }

        .brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            letter-spacing: 5px;
            font-weight: 500;
        }

        .brand p {
            font-size: 10px;
            letter-spacing: 3px;
            color: var(--muted);
            margin-top: 5px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 38px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--navy);
            font-size: 14px;
        }

        .nav-links a.active {
            color: var(--taupe);
            border-bottom: 1px solid var(--taupe);
            padding-bottom: 7px;
        }

        /* Page */

        .page {
            max-width: 1100px;
            margin: 75px auto;
            padding: 0 25px;
        }

        .intro {
            display: grid;
            grid-template-columns: 1.3fr .7fr;
            gap: 45px;
            align-items: end;
            margin-bottom: 45px;
        }

        .eyebrow {
            font-size: 11px;
            letter-spacing: 3px;
            color: var(--taupe);
            margin-bottom: 22px;
        }

        .intro h2 {
            font-family: 'Playfair Display', serif;
            font-weight: 400;
            font-size: clamp(37px, 5vw, 57px);
            line-height: 1.15;
        }

        .intro h2 em {
            color: var(--taupe);
            font-weight: 400;
        }

        .intro-description {
            color: var(--muted);
            line-height: 1.9;
            font-size: 14px;
        }

        /* Form */

        .form-card {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 38px;
            border-radius: 3px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .section-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 400;
        }

        .section-number {
            font-size: 10px;
            letter-spacing: 2px;
            color: var(--taupe);
        }

        label {
            display: block;
            font-size: 12px;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 12px;
        }
 textarea {
            width: 100%;
            min-height: 155px;
            padding: 18px;
            border: 1px solid var(--border);
            background: #FDFCFA;
            font-family: inherit;
            font-size: 14px;
            line-height: 1.8;
            color: var(--navy);
            resize: vertical;
            outline: none;
        }

        textarea:focus {
            border-color: var(--taupe);
        }

        textarea::placeholder {
            color: #AAA39B;
        }

        /* Image Upload */

        .upload-area {
            margin-top: 28px;
        }

        .upload-box {
            border: 1px dashed #CFC4B8;
            padding: 30px 20px;
            background: #FDFCFA;
            text-align: center;
            cursor: pointer;
            transition: .2s;
            display: block;
            margin-bottom: 0;
        }

        .upload-box:hover {
            border-color: var(--taupe);
            background: #F8F5F0;
        }

        .upload-icon {
            font-size: 30px;
            color: var(--taupe);
            margin-bottom: 12px;
        }

        .upload-box p {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
            letter-spacing: 0;
            font-weight: 400;
            margin: 3px 0;
        }

        .upload-box strong {
            color: var(--navy);
            font-weight: 600;
        }

        #image {
            display: none;
        }

        #fileName {
            font-size: 12px;
            color: var(--green);
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        .preview-container {
            display: none;
            margin-top: 18px;
            position: relative;
            width: fit-content;
        }

        #imagePreview {
            display: block;
            max-width: 260px;
            max-height: 200px;
            border: 1px solid var(--border);
            object-fit: cover;
        }

        .remove-image {
            margin-top: 10px;
            padding: 7px 13px;
            background: transparent;
            color: #963F38;
            border: 1px solid #D8B8B2;
            cursor: pointer;
            font-size: 12px;
            font-family: inherit;
        }

        .remove-image:hover {
            background: #F9EDEB;
        }

        /* Button */

        .submit-btn {
            margin-top: 30px;
            width: 100%;
            padding: 17px;
            border: 1px solid var(--navy);
            background: var(--navy);
            color: white;
            font-family: inherit;
            font-size: 12px;
            letter-spacing: 2px;
            cursor: pointer;
            transition: .2s;
        }

        .submit-btn:hover {
            background: #45495C;
        }

        .submit-btn:disabled {
            opacity: .6;
            cursor: wait;
        }

        /* Messages */

        .message {
            display: none;
            padding: 15px;
            margin-top: 22px;
            font-size: 13px;
            line-height: 1.7;
        }

        .message.error {
            display: block;
            color: #963F38;
            background: #F9EDEB;
        }

        .message.success {
            display: block;
            color: #426B4A;
            background: #EDF4ED;
        }

        .message.info {
            display: block;
            color: #74604E;
            background: #F5F0E9;
        }

        /* Result */

        .result {
            display: none;
            margin-top: 35px;
            background: var(--white);
            border: 1px solid var(--border);
            padding: 38px;
        }

        .result-heading {
            margin-bottom: 30px;
        }

        .result-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 400;
            margin-bottom: 8px;
        }
 .result-heading p {
            color: var(--muted);
            font-size: 13px;
        }

        .totals {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 35px;
        }

        .total-box {
            padding: 25px;
            background: var(--bg);
            border: 1px solid var(--border);
        }

        .total-box span {
            display: block;
            font-size: 11px;
            color: var(--muted);
            letter-spacing: 1px;
            margin-bottom: 13px;
        }

        .total-box strong {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 400;
            overflow-wrap: anywhere;
        }

        .items-title {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            font-weight: 400;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 700px;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        th {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 1px;
            background: #FDFCFA;
        }

        td {
            color: var(--navy);
        }

        .exchange-info {
            margin-top: 25px;
            padding: 18px;
            background: var(--bg);
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .unmatched-info {
            margin-top: 15px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .report-note {
            margin-top: 20px;
            font-size: 11px;
            color: #9A9188;
            line-height: 1.7;
        }

        /* Footer */

        .footer {
            border-top: 1px solid var(--border);
            padding: 30px 20px;
            text-align: center;
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 3px;
        }

        /* Responsive */

        @media(max-width: 750px) {
            .navbar {
                flex-direction: column;
                gap: 20px;
            }

            .nav-links {
                gap: 22px;
            }

            .intro {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .page {
                margin: 45px auto;
            }

            .form-card,
            .result {
                padding: 23px;
            }
        }

        @media(max-width: 480px) {
            .totals {
                grid-template-columns: 1fr;
            }

            .brand h1 {
                font-size: 25px;
            }

            .nav-links {
                gap: 15px;
            }

            .nav-links a {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <header class="navbar">

        <div class="brand">
            <h1>ARCHORA</h1>
            <p>ARCHITECTURAL INTELLIGENCE</p>
        </div>

        <nav class="nav-links">
            <a href="/">Home</a>
            <a href="/services">Services</a>
            <a href="/projects">Projects</a>
        </nav>

    </header>


    <main class="page">

        <!-- Introduction -->
        <section class="intro">

            <div>
                <p class="eyebrow">
                    ARCHITECTURAL CONSULTANCY & SPATIAL PLANNING
                </p>

                <h2>
                    Understand Your Space.
                    <br>
                    <em>Estimate With Clarity.</em>
                </h2>
            </div>
 <p class="intro-description">
                Describe your renovation, construction or furnishing
                requirements. Receive an organized cost estimation
                based on your project needs and available market prices.
            </p>

        </section>


        <!-- Estimation Form -->
        <section class="form-card">

            <div class="section-heading">
                <h3>Project Cost Estimation</h3>
                <span class="section-number">ESTIMATE · 01</span>
            </div>

            <form id="estimationForm">

                <label for="prompt">
                    DESCRIBE YOUR REQUIREMENTS
                </label>

                <textarea
                    id="prompt"
                    name="prompt"
                    placeholder="Example: I want a complete bedroom with a bed, wardrobe, mattress, curtains and wall painting..."
                    required
                    maxlength="3000"
                ></textarea>


                <!-- Image Upload -->
                <div class="upload-area">

                    <label>UPLOAD IMAGE (OPTIONAL)</label>

                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept="image/png, image/jpeg, image/webp"
                    >

                    <label for="image" class="upload-box">

                        <div class="upload-icon">＋</div>

                        <p>
                            <strong>Upload an Image</strong>
                        </p>

                        <p>
                            Click to browse or select an image from your device
                        </p>

                        <p>
                            JPG, PNG or WEBP · Maximum 5 MB
                        </p>

                    </label>

                    <p id="fileName"></p>

                    <div class="preview-container" id="previewContainer">

                        <img
                            id="imagePreview"
                            src=""
                            alt="Selected image preview"
                        >

                        <button
                            type="button"
                            class="remove-image"
                            id="removeImage"
                        >
                            Remove Image
                        </button>

                    </div>

                </div>


                <button
                    type="submit"
                    class="submit-btn"
                    id="submitBtn"
                >
                    GENERATE COST ESTIMATE
                </button>

            </form>


            <div id="message" class="message"></div>

        </section>


        <!-- Estimation Result -->
        <section class="result" id="result">

            <div class="result-heading">

                <p class="eyebrow">ESTIMATION REPORT</p>

                <h3>Your Estimated Costs</h3>

                <p>
                    A breakdown of the estimated expenses for your request.
                </p>

            </div>


            <!-- Total Prices -->
            <div class="totals">

                <div class="total-box">
                    <span>MINIMUM ESTIMATED COST · USD</span>
                    <strong id="minUsd">-</strong>
                </div>

                <div class="total-box">
                    <span>MAXIMUM ESTIMATED COST · USD</span>
                    <strong id="maxUsd">-</strong>
                </div>

                <div class="total-box">
                    <span>MINIMUM ESTIMATED COST · SYP</span>
                    <strong id="minSyp">-</strong>
                </div>

                <div class="total-box">
                    <span>MAXIMUM ESTIMATED COST · SYP</span>
                    <strong id="maxSyp">-</strong>
                </div>

            </div>
 <!-- Items -->
            <h3 class="items-title">
                Items Breakdown
            </h3>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>ITEM</th>
                            <th>CATEGORY</th>
                            <th>QUANTITY</th>
                            <th>UNIT</th>
                            <th>MIN UNIT PRICE</th>
                            <th>MAX UNIT PRICE</th>
                        </tr>
                    </thead>

                    <tbody id="itemsBody"></tbody>

                </table>

            </div>


            <div class="exchange-info" id="exchangeInfo"></div>

            <div class="unmatched-info" id="unmatchedInfo"></div>

            <p class="report-note">
                This report provides an estimated cost based on the
                available price catalog. Actual prices may vary depending
                on product quality, location and market conditions.
            </p>

        </section>

    </main>


    <footer class="footer">
        ARCHORA · ARCHITECTURAL INTELLIGENCE
    </footer>


    <script>

        // Elements

        const form = document.getElementById('estimationForm');

        const submitBtn = document.getElementById('submitBtn');

        const message = document.getElementById('message');

        const result = document.getElementById('result');

        const imageInput = document.getElementById('image');

        const fileName = document.getElementById('fileName');

        const imagePreview = document.getElementById('imagePreview');

        const previewContainer = document.getElementById('previewContainer');

        const removeImageBtn = document.getElementById('removeImage');

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        ).content;


        let previewUrl = null;


        // Display Messages

        function showMessage(text, type) {

            message.textContent = text;

            message.className = 'message ' + type;

        }


        // Number Formatting

        function formatNumber(value) {

            return Number(value).toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

        }


        // Image Preview

        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            clearPreview();

            if (!file) {
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                showMessage(
                    'Please select a JPG, PNG or WEBP image.',
                    'error'
                );

                this.value = '';

                return;
            }

            if (file.size > 5 * 1024 * 1024) {

                showMessage(
                    'Image size must not exceed 5 MB.',
                    'error'
                );

                this.value = '';

                return;
            }

            previewUrl = URL.createObjectURL(file);

            imagePreview.src = previewUrl;

            previewContainer.style.display = 'block';

            fileName.textContent = 'Selected image: ' + file.name;

            message.className = 'message';

        });


        // Clear Image Preview

        function clearPreview() {

            if (previewUrl) {

                URL.revokeObjectURL(previewUrl);

                previewUrl = null;

            }

            imagePreview.removeAttribute('src');

            previewContainer.style.display = 'none';

            fileName.textContent = '';

        }


        // Remove Selected Image

        removeImageBtn.addEventListener('click', function () {

            imageInput.value = '';

            clearPreview();

        });
// Display Estimation Results

        function displayEstimation(estimation) {

            document.getElementById('minUsd').textContent =
                formatNumber(estimation.min_total) + ' USD';

            document.getElementById('maxUsd').textContent =
                formatNumber(estimation.max_total) + ' USD';

            document.getElementById('minSyp').textContent =
                formatNumber(estimation.min_total_syp) + ' SYP';

            document.getElementById('maxSyp').textContent =
                formatNumber(estimation.max_total_syp) + ' SYP';


            // Items Table

            const itemsBody = document.getElementById('itemsBody');

            itemsBody.replaceChildren();

            (estimation.items || []).forEach(item => {

                const row = document.createElement('tr');

                const values = [
                    item.name,
                    item.category,
                    item.quantity,
                    item.unit,
                    formatNumber(item.min_unit_price) + ' USD',
                    formatNumber(item.max_unit_price) + ' USD'
                ];

                values.forEach(value => {

                    const cell = document.createElement('td');

                    cell.textContent = value;

                    row.appendChild(cell);

                });

                itemsBody.appendChild(row);

            });


            // Exchange Rate

            document.getElementById('exchangeInfo').textContent =

                'Exchange rate: 1 USD = ' +

                formatNumber(estimation.exchange_rate) +

                ' SYP | Source: ' +

                (estimation.exchange_rate_source || 'Not specified') +

                (estimation.exchange_rate_updated_at
                    ? ' | Bulletin date: ' + estimation.exchange_rate_updated_at
                    : '');


            // Unmatched Items

            const unmatched = estimation.unmatched_items || [];

            const unmatchedInfo = document.getElementById('unmatchedInfo');

            if (unmatched.length > 0) {

                unmatchedInfo.textContent =
                    'Items without matching prices: ' +
                    unmatched.map(item => item.name).join(', ');

            } else {

                unmatchedInfo.textContent =
                    'All requested items were matched with the price catalog.';

            }


            result.style.display = 'block';

            result.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        }


        // Submit Cost Estimation

        form.addEventListener('submit', async function (event) {

            event.preventDefault();

            message.className = 'message';

            result.style.display = 'none';

            submitBtn.disabled = true;

            submitBtn.textContent = 'ANALYZING YOUR REQUEST...';


            const formData = new FormData();

            const prompt = document.getElementById('prompt').value.trim();

            formData.append('prompt', prompt);


            const image = imageInput.files[0];

            if (image) {

                formData.append('image', image);

            }


            try {

                const response = await fetch(
                    '/api/client/cost-estimations',
                    {
                        method: 'POST',

                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },

                        credentials: 'same-origin',

                        body: formData
                    }
                );


                const data = await response.json();


                if (!response.ok) {

                    if (response.status === 401 || response.status === 419) {

                        throw new Error(
                            'Your session has expired. Please log in again.'
                        );
 }

                    if (response.status === 422) {

                        const errors = data.errors
                            ? Object.values(data.errors).flat().join(' ')
                            : data.message;

                        throw new Error(errors || 'Please check your input.');

                    }

                    throw new Error(
                        data.message || 'Unable to generate the cost estimation.'
                    );

                }


                // Clarification Required

                if (data.needs_clarification) {

                    showMessage(
                        'More information is needed: ' +
                        (data.questions || []).join(' | '),
                        'info'
                    );

                    return;

                }


                // Successful Estimation

                if (!data.estimation) {

                    throw new Error(
                        'The estimation response is incomplete.'
                    );

                }

                displayEstimation(data.estimation);

                showMessage(
                    'Your cost estimation has been created successfully!',
                    'success'
                );


            } catch (error) {

                showMessage(error.message, 'error');

            } finally {

                submitBtn.disabled = false;

                submitBtn.textContent = 'GENERATE COST ESTIMATE';

            }

        });

    </script>

</body>
</html>