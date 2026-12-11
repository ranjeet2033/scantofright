@extends('layouts.app')

@section('content')
<!-- Include intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/css/intlTelInput.css">

<style>
    .auth-page-bg {
        background-color: #f4f7f9;
        min-height: calc(100vh - 100px);
        padding: 50px 0;
        font-family: 'Inter', sans-serif;
    }

    .auth-container {
        max-width: 580px;
        margin: 0 auto;
    }

    /* Social Profile Styling */
    .social-card {
        background: #ffffff;
        border: 1px solid #dcdde1;
        border-radius: 4px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .social-header {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        padding: 12px;
        text-align: center;
    }

    .social-btn {
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        background: #ffffff;
        color: #004d4d;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }

    .social-btn:hover {
        background-color: #f8fafc;
        border-color: #94a3b8;
        color: #008080;
    }

    /* Main Tabbed Card */
    .auth-card {
        background: #ffffff;
        border: 1px solid #dcdde1;
        border-radius: 4px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .auth-tabs {
        display: flex;
        border-bottom: 1px solid #e2e8f0;
    }

    .auth-tab {
        flex: 1;
        text-align: center;
        padding: 16px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
    }

    .auth-tab.active {
        background-color: #007bff;
        color: #ffffff !important;
    }

    .auth-tab.inactive {
        background-color: #f8fafc;
        color: #475569 !important;
    }

    .auth-tab.inactive:hover {
        background-color: #f1f5f9;
        color: #008080 !important;
    }

    /* Form Fields */
    .auth-body {
        padding: 30px;
    }

    .form-label-auth {
        font-size: 0.85rem;
        font-weight: 700;
        color: #008080;
        margin-bottom: 6px;
        display: block;
    }

    .form-control-auth, .form-select-auth {
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        padding: 10px 12px;
        font-size: 0.9rem;
        color: #334155;
        width: 100%;
        transition: border-color 0.15s;
    }

    .form-control-auth:focus, .form-select-auth:focus {
        border-color: #007bff;
        outline: none;
    }

    .password-input-wrap {
        position: relative;
    }

    .password-input-wrap .form-control-auth {
        padding-right: 42px;
    }

    .password-toggle-btn {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #64748b;
        padding: 4px 6px;
        cursor: pointer;
        line-height: 1;
    }

    .password-toggle-btn:hover {
        color: #0f172a;
    }

    /* Secure Your Account Section */
    .secure-section {
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        overflow: hidden;
        margin-top: 30px;
        margin-bottom: 25px;
    }

    .secure-header {
        background-color: #0d52a1;
        color: #ffffff;
        padding: 12px 15px;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .secure-body {
        padding: 20px;
        background-color: #ffffff;
    }

    .secure-instructions {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 15px;
    }

    /* Password validation list */
    .checklist-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        padding: 15px;
        margin-top: 15px;
        font-size: 0.8rem;
    }

    .checklist-item {
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
    }

    .checklist-item.invalid {
        color: #dc2626;
    }

    .checklist-item.valid {
        color: #16a34a;
    }

    /* intl-tel-input override */
    .iti {
        width: 100%;
    }

    /* Register Button */
    .btn-auth-register {
        background-color: #69b33a;
        border: 1px solid #69b33a;
        color: #ffffff;
        font-weight: 700;
        padding: 14px;
        width: 100%;
        border-radius: 4px;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: background-color 0.2s;
    }

    .btn-auth-register:hover {
        background-color: #55942d;
    }
</style>

@php
$countries = [
    "Afghanistan", "Albania", "Algeria", "Andorra", "Angola", "Antigua and Barbuda", "Argentina", "Armenia", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bhutan", "Bolivia", "Bosnia and Herzegovina", "Botswana", "Brazil", "Brunei", "Bulgaria", "Burkina Faso", "Burundi", "Côte d'Ivoire", "Cabo Verde", "Cambodia", "Cameroon", "Canada", "Central African Republic", "Chad", "Chile", "China", "Colombia", "Comoros", "Congo", "Costa Rica", "Croatia", "Cuba", "Cyprus", "Czechia", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Eswatini", "Ethiopia", "Fiji", "Finland", "France", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Greece", "Grenada", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Honduras", "Hungary", "Iceland", "India", "Indonesia", "Iran", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Kuwait", "Kyrgyzstan", "Laos", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libya", "Liechtenstein", "Lithuania", "Luxembourg", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Mauritania", "Mauritius", "Mexico", "Micronesia", "Moldova", "Monaco", "Mongolia", "Montenegro", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "New Zealand", "Nicaragua", "Niger", "Nigeria", "North Korea", "Norway", "Oman", "Pakistan", "Palau", "Palestine", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Poland", "Portugal", "Qatar", "Romania", "Russia", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Samoa", "San Marino", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Korea", "Spain", "Sri Lanka", "Sudan", "Suriname", "Sweden", "Switzerland", "Syria", "Tajikistan", "Tanzania", "Thailand", "Togo", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States of America", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Yemen", "Zambia", "Zimbabwe"
];
@endphp

<div class="auth-page-bg">
    <div class="container">
        <div class="auth-container">

            {{-- Social Card (Google login disabled)
            <div class="social-card">
                <div class="social-header">Continue with a social profile</div>
                <div class="card-body p-3">
                    <div class="row g-2 justify-content-center">
                        <div class="col-4">
                            <a href="{{ route('auth.google') }}" class="social-btn">
                                <i class="fab fa-google" style="color: #ea4335; font-size: 0.95rem;"></i>
                                Google
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            --}}

            <!-- Tabbed Auth Card -->
            <div class="auth-card">
                <div class="auth-tabs">
                    <a href="{{ route('login') }}" class="auth-tab inactive">SIGN IN</a>
                    <a href="{{ route('register') }}" class="auth-tab active">CREATE ACCOUNT</a>
                </div>
                
                <div class="auth-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        @if($errors->any())
                            <div class="alert alert-danger mb-4" style="border-radius: 4px; font-size: 0.85rem; padding: 10px 15px;">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label-auth">First Name *</label>
                                <input type="text" name="first_name" class="form-control-auth" value="{{ old('first_name') }}" required autofocus>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-auth">Surname *</label>
                                <input type="text" name="surname" class="form-control-auth" value="{{ old('surname') }}" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label-auth">Country *</label>
                                <select name="country" id="country" class="form-select-auth" required>
                                    <option value="">Please Select</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country }}" {{ old('country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label-auth">Telephone *</label>
                                <input type="tel" id="telephone" name="telephone" class="form-control-auth" value="{{ old('telephone') }}" required>
                                <input type="hidden" name="full_telephone" id="full_telephone" value="{{ old('full_telephone') }}">
                                <div id="phone-error-msg" class="text-danger mt-1" style="font-size: 0.78rem; display: none;"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label-auth">Email *</label>
                            <input type="email" name="email" class="form-control-auth" value="{{ old('email') }}" required>
                        </div>

                        <!-- Secure Your Account Block -->
                        <div class="secure-section">
                            <div class="secure-header">Secure Your Account</div>
                            <div class="secure-body">
                                <div class="secure-instructions">Please create a strong password to protect your account.</div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label-auth">Create Password: *</label>
                                        <div class="password-input-wrap">
                                            <input type="password" id="password" name="password" class="form-control-auth" required>
                                            <button type="button" class="password-toggle-btn" aria-label="Show password" data-target="password">
                                                <i class="far fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-auth">Repeat Password: *</label>
                                        <div class="password-input-wrap">
                                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control-auth" required>
                                            <button type="button" class="password-toggle-btn" aria-label="Show password" data-target="password_confirmation">
                                                <i class="far fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Checklist -->
                                <div class="checklist-box">
                                    <div class="row">
                                        <div class="col-6 mb-2 checklist-item invalid" id="rule-length">
                                            <span class="indicator">✗</span> At least 8 characters
                                        </div>
                                        <div class="col-6 mb-2 checklist-item invalid" id="rule-number">
                                            <span class="indicator">✗</span> At least 1 number
                                        </div>
                                        <div class="col-6 checklist-item invalid" id="rule-case">
                                            <span class="indicator">✗</span> Lower & Upper letters
                                        </div>
                                        <div class="col-6 checklist-item invalid" id="rule-symbol">
                                            <span class="indicator">✗</span> At least 1 symbol
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-auth-register">
                            REGISTER
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Include intl-tel-input JS -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/intlTelInput.min.js"></script>
<script>
    // Initialize Phone Flag Selector
    const countrySelect = document.querySelector("#country");
    const phoneInput = document.querySelector("#telephone");
    const fullPhoneInput = document.querySelector("#full_telephone");
    const phoneErrorMsg = document.querySelector("#phone-error-msg");
    const registerForm = document.querySelector('form[action="{{ route('register') }}"]');

    const countryIsoMap = {
        "India": "in",
        "United Kingdom": "gb",
        "United States of America": "us",
        "Canada": "ca",
        "United Arab Emirates": "ae",
        "Australia": "au",
        "Germany": "de",
        "France": "fr",
        "Singapore": "sg",
        "China": "cn",
        "Japan": "jp",
        "Pakistan": "pk",
        "Bangladesh": "bd",
        "Sri Lanka": "lk",
        "Nepal": "np",
        "Saudi Arabia": "sa",
        "Qatar": "qa",
        "Oman": "om",
        "Kuwait": "kw",
        "Bahrain": "bh",
        "Malaysia": "my",
        "Indonesia": "id",
        "South Africa": "za",
        "Nigeria": "ng",
        "Kenya": "ke"
    };

    const initialIso = countryIsoMap[countrySelect.value] || "gb";
    const iti = window.intlTelInput(phoneInput, {
        initialCountry: initialIso,
        separateDialCode: true,
        preferredCountries: ["in", "gb", "us", "ca", "ae"],
        utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@18.2.1/build/js/utils.js",
    });

    function isValidIndianPhone(raw) {
        const cleaned = raw.replace(/[\s\-\(\)\.]+/g, "");
        let national = cleaned;
        if (cleaned.startsWith("+91")) {
            national = cleaned.slice(3);
        } else if (cleaned.startsWith("91") && cleaned.length === 12) {
            national = cleaned.slice(2);
        } else if (cleaned.startsWith("0") && cleaned.length === 11) {
            national = cleaned.slice(1);
        }
        return /^[6-9]\d{9}$/.test(national);
    }

    function syncCountryToPhone() {
        const selectedCountry = countrySelect.value;
        const iso = countryIsoMap[selectedCountry];
        if (iso) {
            iti.setCountry(iso);
        }
        if (selectedCountry === "India") {
            phoneInput.placeholder = "9876543210 (10-digit Indian mobile)";
        } else {
            phoneInput.placeholder = "";
        }
        phoneErrorMsg.style.display = "none";
    }

    countrySelect.addEventListener("change", syncCountryToPhone);

    // Sync initial state on page load (e.g., after validation redirect)
    if (countrySelect.value) {
        syncCountryToPhone();
    }

    phoneInput.addEventListener("input", function() {
        phoneErrorMsg.style.display = "none";
    });

    registerForm.addEventListener("submit", function(e) {
        const selectedCountry = countrySelect.value;
        if (selectedCountry === "India") {
            iti.setCountry("in");
            if (!isValidIndianPhone(phoneInput.value)) {
                e.preventDefault();
                phoneErrorMsg.textContent = "Please enter a valid 10-digit Indian mobile number (starting with 6-9).";
                phoneErrorMsg.style.display = "block";
                phoneInput.focus();
                return;
            }
        }
        fullPhoneInput.value = iti.getNumber() || phoneInput.value;
    });

    // Password Validation Rules Real-time Checker
    const passwordInput = document.querySelector("#password");
    
    const ruleLength = document.querySelector("#rule-length");
    const ruleNumber = document.querySelector("#rule-number");
    const ruleCase = document.querySelector("#rule-case");
    const ruleSymbol = document.querySelector("#rule-symbol");

    passwordInput.addEventListener("input", function() {
        const val = passwordInput.value;

        // 1. Length >= 8
        if (val.length >= 8) {
            setValid(ruleLength);
        } else {
            setInvalid(ruleLength);
        }

        // 2. Contains number
        if (/\d/.test(val)) {
            setValid(ruleNumber);
        } else {
            setInvalid(ruleNumber);
        }

        // 3. Lower & Upper case letters
        if (/[a-z]/.test(val) && /[A-Z]/.test(val)) {
            setValid(ruleCase);
        } else {
            setInvalid(ruleCase);
        }

        // 4. Special symbol
        if (/[^A-Za-z0-9]/.test(val)) {
            setValid(ruleSymbol);
        } else {
            setInvalid(ruleSymbol);
        }
    });

    function setValid(element) {
        element.classList.remove("invalid");
        element.classList.add("valid");
        element.querySelector(".indicator").innerText = "✓";
    }

    function setInvalid(element) {
        element.classList.remove("valid");
        element.classList.add("invalid");
        element.querySelector(".indicator").innerText = "✗";
    }

    document.querySelectorAll('.password-toggle-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-target'));
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
            btn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });
    });
</script>
@endsection


