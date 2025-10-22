@extends('layouts.masterlayout')
@section('title', 'User - Edit')
@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid mt-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success bg-green-200 text-black border-l-4 border-green-500 ps-3 small shadow-sm mb-4"
                                id="successMessage">
                                {{ session('success') }}
                            </div>
                            <script>
                                setTimeout(() => {
                                    document.getElementById('successMessage').style.display = 'none';
                                }, 5000);
                            </script>
                        @endif

                        {{-- Header --}}
                        <div class="flex justify-between items-center pb-3 border-b-4 border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <a href="{{ route('clients.index') }}" class="hover:underline">Clients</a> / Edit
                            </h2>
                            <a href="{{ route('clients.index') }}"
                                class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                Back
                            </a>
                        </div>

                        <form action="{{ route('clients.update', $client->id) }}" method="POST" class="max-w-4xl mt-4 p-4"
                            id="clientForm" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                {{-- Client Name --}}
                                <div class="mb-4">
                                    <label for="client_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Client Name <span class="text-red-600">*</span>
                                    </label>
                                    <input type="text" name="client_name" id="client_name"
                                        placeholder="Enter Client Name"
                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                        value="{{ old('client_name', $client->client_name) }}">
                                    @error('client_name')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @else
                                        <div class="error-message text-red-500 text-sm mt-1" id="client_name_error"></div>
                                        @endif
                                    </div>

                                    {{-- Email --}}
                                    <div class="mb-4">
                                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                                            Email <span class="text-red-600">*</span>
                                        </label>
                                        <input type="email" name="email" id="email" placeholder="Enter Email"
                                            class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                            value="{{ old('email', $client->email) }}">
                                        @error('email')
                                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                        @else
                                            <div class="error-message text-red-500 text-sm mt-1" id="email_error"></div>
                                            @endif
                                        </div>

                                        {{-- Phone No --}}
                                        <div class="mb-4">
                                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                                                Phone No
                                            </label>
                                            <input type="tel" name="phone_no" id="phone"
                                                class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 iti-input"
                                                value="{{ old('phone_no', $client->phone_no) }}">
                                            <input type="hidden" name="phone_error" id="phone_error">
                                            <span id="phone-valid-msg" class="hide valid">✓ Valid number</span>
                                            <span id="phone-error-msg" class="hide error"></span>
                                            @error('phone_no')
                                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                @endif
                                            </div>

                                            {{-- WhatsApp --}}
                                            <div class="mb-4">
                                                <label for="whatsapp" class="block text-sm font-medium text-gray-700 mb-1">
                                                    WhatsApp
                                                </label>
                                                <input type="tel" name="whatsapp" id="whatsapp"
                                                    class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 iti-input"
                                                    value="{{ old('whatsapp', $client->whatsapp) }}">
                                                <input type="hidden" name="whatsapp_error" id="whatsapp_error">
                                                <span id="whatsapp-valid-msg" class="hide valid">✓ Valid number</span>
                                                <span id="whatsapp-error-msg" class="hide error"></span>
                                                @error('whatsapp')
                                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                    @endif
                                                </div>

                                                {{-- Designation --}}
                                                <div class="mb-4">
                                                    <label for="designation" class="block text-sm font-medium text-gray-700 mb-1">
                                                        Designation
                                                    </label>
                                                    <input type="text" name="designation" id="designation"
                                                        placeholder="Enter Designation"
                                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                                        value="{{ old('designation', $client->designation) }}">
                                                    @error('designation'),
                                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                        @endif
                                                    </div>

                                                    {{-- City --}}
                                                    <div class="mb-4">
                                                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">
                                                            City
                                                        </label>
                                                        <input type="text" name="city" id="city" placeholder="Enter City"
                                                            class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                                            value="{{ old('city', $client->city) }}">
                                                        @error('city')
                                                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                            @endif
                                                        </div>

                                                        {{-- Country --}}
                                                        <div class="mb-4">
                                                            <label for="country" class="block text-sm font-medium text-gray-700 mb-1">
                                                                Country <span class="text-red-600">*</span>
                                                            </label>
                                                            <input type="text" name="country" id="country" placeholder="Enter Country"
                                                                class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                                                value="{{ old('country', $client->country) }}">
                                                            @error('country')
                                                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                            @else
                                                                <div class="error-message text-red-500 text-sm mt-1" id="country_error"></div>
                                                                @endif
                                                            </div>

                                                            {{-- TimeZone --}}
                                                            <div class="mb-4">
                                                                <label for="timezone" class="block text-sm font-medium text-gray-700 mb-1">
                                                                    TimeZone <span class="text-red-600">*</span>
                                                                </label>
                                                                <input type="text" name="timezone" id="timezone" placeholder="Enter TimeZone"
                                                                    class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                                                    value="{{ old('timezone', $client->timezone) }}">
                                                                @error('timezone')
                                                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                                @else
                                                                    <div class="error-message text-red-500 text-sm mt-1" id="timezone_error"></div>
                                                                    @endif
                                                                </div>

                                                                {{-- Industry --}}
                                                                <div class="mb-4">
                                                                    <label for="industry" class="block text-sm font-medium text-gray-700 mb-1">
                                                                        Industry
                                                                    </label>
                                                                    <input type="text" name="industry" id="industry" placeholder="Enter Industry"
                                                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                                                        value="{{ old('industry', $client->industry) }}">
                                                                    @error('industry')
                                                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                                        @endif
                                                                    </div>

                                                                    {{-- Gender --}}
                                                                    <div class="mb-4">
                                                                        <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                                                        <div class="flex items-center gap-4">
                                                                            <label class="flex items-center">
                                                                                <input type="radio" name="gender" value="Male"
                                                                                    class="mr-2 text-blue-500 focus:ring-blue-500"
                                                                                    {{ old('gender', $client->gender) == 'Male' ? 'checked' : '' }}>
                                                                                Male
                                                                            </label>
                                                                            <label class="flex items-center">
                                                                                <input type="radio" name="gender" value="Female"
                                                                                    class="mr-2 text-blue-500 focus:ring-blue-500"
                                                                                    {{ old('gender', $client->gender) == 'Female' ? 'checked' : '' }}>
                                                                                Female
                                                                            </label>
                                                                        </div>
                                                                        @error('gender')
                                                                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                                            @endif
                                                                        </div>

                                                                        {{-- Status --}}
                                                                        <div class="mb-4">
                                                                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                                                            <div class="flex items-center gap-4">
                                                                                <label class="flex items-center">
                                                                                    <input type="radio" name="status" value="Active"
                                                                                        class="mr-2 text-blue-500 focus:ring-blue-500"
                                                                                        {{ old('status', $client->status) == 'Active' ? 'checked' : '' }}>
                                                                                    Active
                                                                                </label>
                                                                                <label class="flex items-center">
                                                                                    <input type="radio" name="status" value="Inactive"
                                                                                        class="mr-2 text-blue-500 focus:ring-blue-500"
                                                                                        {{ old('status', $client->status) == 'Inactive' ? 'checked' : '' }}>
                                                                                    Inactive
                                                                                </label>
                                                                            </div>
                                                                            @error('status')
                                                                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                                                            @else
                                                                                <div class="error-message text-red-500 text-sm mt-1" id="status_error"></div>
                                                                                @endif
                                                                            </div>
                                                                        </div>

                                                                        <div class="flex justify-end mt-6">
                                                                            <button type="submit" class="btn btn-outline-dark">
                                                                                Submit
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </section>
                                                </div>

                                                <style>
                                                    .iti {
                                                        width: 100%;
                                                    }

                                                    .iti__flag-container {
                                                        padding-left: 8px;
                                                    }

                                                    .iti-input {
                                                        padding-left: 60px !important;
                                                    }

                                                    .iti__country-list {
                                                        z-index: 10;
                                                    }

                                                    .hide {
                                                        display: none;
                                                    }

                                                    .valid {
                                                        color: green;
                                                    }

                                                    .error {
                                                        color: red;
                                                        display: block;
                                                        margin-top: 4px;
                                                    }

                                                    .error-border {
                                                        border-color: red !important;
                                                    }

                                                    .error-message:empty {
                                                        display: none;
                                                    }
                                                </style>
                                            @endsection

                                            @push('scripts')
                                                <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
                                                <script>
                                                    // Initialize intl-tel-input for phone and WhatsApp
                                                    const phoneInput = document.querySelector("#phone");
                                                    const whatsappInput = document.querySelector("#whatsapp");
                                                    const phoneErrorMsg = document.querySelector("#phone-error-msg");
                                                    const phoneValidMsg = document.querySelector("#phone-valid-msg");
                                                    const whatsappErrorMsg = document.querySelector("#whatsapp-error-msg");
                                                    const whatsappValidMsg = document.querySelector("#whatsapp-valid-msg");
                                                    const phoneErrorField = document.querySelector("#phone_error");
                                                    const whatsappErrorField = document.querySelector("#whatsapp_error");

                                                    // Assume these values come from your backend (e.g., Laravel Blade)
                                                    const savedPhone = "{{ $client->phone ?? '' }}";
                                                    const savedPhoneCountryCode = "{{ $client->phone_country_code ?? '' }}";
                                                    const savedWhatsApp = "{{ $client->whatsapp ?? '' }}";
                                                    const savedWhatsAppCountryCode = "{{ $client->whatsapp_country_code ?? '' }}";

                                                    const phoneIti = window.intlTelInput(phoneInput, {
                                                        initialCountry: savedPhoneCountryCode || "us", // Use saved country code or fallback
                                                        loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js"),
                                                    });

                                                    const whatsappIti = window.intlTelInput(whatsappInput, {
                                                        initialCountry: savedWhatsAppCountryCode || "us", // Use saved country code or fallback
                                                        loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js"),
                                                    });

                                                    // Set saved phone numbers
                                                    if (savedPhone) {
                                                        phoneIti.setNumber(savedPhone); // Set international number
                                                    }
                                                    if (savedWhatsApp) {
                                                        whatsappIti.setNumber(savedWhatsApp); // Set international number
                                                    }

                                                    const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

                                                    function resetField(input, errorMsg, validMsg, errorField) {
                                                        input.classList.remove("error-border");
                                                        errorMsg.classList.add("hide");
                                                        validMsg.classList.add("hide");
                                                        errorMsg.textContent = "";
                                                        errorField.value = "";
                                                    }

                                                    function showError(input, errorMsg, validMsg, errorField, message) {
                                                        input.classList.add("error-border");
                                                        errorMsg.classList.remove("hide");
                                                        validMsg.classList.add("hide");
                                                        errorMsg.textContent = message;
                                                        errorField.value = message;
                                                    }

                                                    function showValid(input, errorMsg, validMsg, errorField) {
                                                        input.classList.remove("error-border");
                                                        errorMsg.classList.add("hide");
                                                        validMsg.classList.remove("hide");
                                                        errorField.value = "";
                                                    }

                                                    // Validate phone or WhatsApp number (returns true if valid or empty)
                                                    function validateNumber(input, iti, errorMsg, validMsg, errorField) {
                                                        resetField(input, errorMsg, validMsg, errorField);
                                                        if (!input.value.trim()) {
                                                            return true; // Empty is valid (optional field)
                                                        }
                                                        if (!iti.getSelectedCountryData().iso2) {
                                                            showError(input, errorMsg, validMsg, errorField, "Please select a country");
                                                            return false;
                                                        }
                                                        if (iti.isValidNumber()) {
                                                            showValid(input, errorMsg, validMsg, errorField);
                                                            return true;
                                                        }
                                                        const errorCode = iti.getValidationError();
                                                        showError(input, errorMsg, validMsg, errorField, errorMap[errorCode] || "Invalid number");
                                                        return false;
                                                    }

                                                    // Minimal client-side check for required fields
                                                    function checkRequiredFields() {
                                                        const requiredFields = [{
                                                                id: "client_name",
                                                                error: "Client name is required",
                                                                element: document.querySelector("#client_name")
                                                            },
                                                            {
                                                                id: "email",
                                                                error: "Email is required",
                                                                element: document.querySelector("#email")
                                                            },
                                                            {
                                                                id: "country",
                                                                error: "Country is required",
                                                                element: document.querySelector("#country")
                                                            },
                                                            {
                                                                id: "timezone",
                                                                error: "Timezone is required",
                                                                element: document.querySelector("#timezone")
                                                            },
                                                            {
                                                                id: "status",
                                                                error: "Status is required",
                                                                element: document.querySelector("input[name='status']:checked")
                                                            },
                                                        ];
                                                        let isValid = true;

                                                        requiredFields.forEach(({
                                                            id,
                                                            error,
                                                            element
                                                        }) => {
                                                            const errorElement = document.querySelector(`#${id}_error`);
                                                            if (!element || !element.value.trim()) {
                                                                errorElement.textContent = error;
                                                                isValid = false;
                                                            } else {
                                                                errorElement.textContent = "";
                                                            }
                                                        });

                                                        return isValid;
                                                    }

                                                    // Event listeners for phone
                                                    phoneInput.addEventListener("blur", () => validateNumber(phoneInput, phoneIti, phoneErrorMsg, phoneValidMsg,
                                                        phoneErrorField));
                                                    phoneInput.addEventListener("change", () => resetField(phoneInput, phoneErrorMsg, phoneValidMsg, phoneErrorField));
                                                    phoneInput.addEventListener("keyup", () => resetField(phoneInput, phoneErrorMsg, phoneValidMsg, phoneErrorField));
                                                    phoneInput.addEventListener("countrychange", () => resetField(phoneInput, phoneErrorMsg, phoneValidMsg,
                                                        phoneErrorField));

                                                    // Event listeners for WhatsApp
                                                    whatsappInput.addEventListener("blur", () => validateNumber(whatsappInput, whatsappIti, whatsappErrorMsg,
                                                        whatsappValidMsg, whatsappErrorField));
                                                    whatsappInput.addEventListener("change", () => resetField(whatsappInput, whatsappErrorMsg, whatsappValidMsg,
                                                        whatsappErrorField));
                                                    whatsappInput.addEventListener("keyup", () => resetField(whatsappInput, whatsappErrorMsg, whatsappValidMsg,
                                                        whatsappErrorField));
                                                    whatsappInput.addEventListener("countrychange", () => resetField(whatsappInput, whatsappErrorMsg, whatsappValidMsg,
                                                        whatsappErrorField));

                                                    // Form submission
                                                    document.getElementById("clientForm").addEventListener("submit", (e) => {
                                                        e.preventDefault(); // Prevent default submission

                                                        // Check required fields
                                                        const isRequiredValid = checkRequiredFields();

                                                        // Validate phone and WhatsApp numbers
                                                        const isPhoneValid = validateNumber(phoneInput, phoneIti, phoneErrorMsg, phoneValidMsg,
                                                        phoneErrorField);
                                                        const isWhatsAppValid = validateNumber(whatsappInput, whatsappIti, whatsappErrorMsg, whatsappValidMsg,
                                                            whatsappErrorField);

                                                        // Add country codes to form data
                                                        if (isRequiredValid && isPhoneValid && isWhatsAppValid) {
                                                            // Create hidden inputs for country codes
                                                            const phoneCountryInput = document.createElement("input");
                                                            phoneCountryInput.type = "hidden";
                                                            phoneCountryInput.name = "phone_country_code";
                                                            phoneCountryInput.value = phoneIti.getSelectedCountryData().iso2 || "";
                                                            document.getElementById("clientForm").appendChild(phoneCountryInput);

                                                            const whatsappCountryInput = document.createElement("input");
                                                            whatsappCountryInput.type = "hidden";
                                                            whatsappCountryInput.name = "whatsapp_country_code";
                                                            whatsappCountryInput.value = whatsappIti.getSelectedCountryData().iso2 || "";
                                                            document.getElementById("clientForm").appendChild(whatsappCountryInput);

                                                            // Set phone and WhatsApp numbers in international format
                                                            if (phoneInput.value.trim()) {
                                                                phoneInput.value = phoneIti.getNumber(); // International format
                                                            }
                                                            if (whatsappInput.value.trim()) {
                                                                whatsappInput.value = whatsappIti.getNumber(); // International format
                                                            }

                                                            document.getElementById("clientForm").submit();
                                                        }
                                                    });
                                                </script>
                                            @endpush
