// Authentication Handling for KolkataCommercials
// Connected to local PHP API with fallback to local simulation

const getBackendUrl = () => {
  if (window.location.protocol === 'file:') {
    return 'http://localhost/real_estate-main/backend/api';
  }
  const path = window.location.pathname;
  const dir = path.substring(0, path.lastIndexOf('/'));
  return `${window.location.origin}${dir}/backend/api`;
};
const BACKEND_URL = getBackendUrl();
let registeredEmail = "";

document.addEventListener("DOMContentLoaded", () => {
  const loginForm = document.getElementById("loginForm");
  const signupForm = document.getElementById("signupForm");
  const otpForm = document.getElementById("otpForm");
  const resendOtpBtn = document.getElementById("resendOtpBtn");

  if (loginForm) {
    loginForm.addEventListener("submit", handleLogin);
  }

  if (signupForm) {
    signupForm.addEventListener("submit", handleSignup);
  }

  if (otpForm) {
    otpForm.addEventListener("submit", handleOTP);
  }

  if (resendOtpBtn) {
    resendOtpBtn.addEventListener("click", handleResendOTP);
  }
});

// Switch between Log In and Register forms
window.switchTab = function(tabName) {
  const tabShowLogin = document.getElementById("tabShowLogin");
  const tabShowSignup = document.getElementById("tabShowSignup");
  const loginForm = document.getElementById("loginForm");
  const signupForm = document.getElementById("signupForm");
  const otpForm = document.getElementById("otpForm");

  // Reset errors
  document.getElementById("loginError").style.display = "none";
  document.getElementById("signupError").style.display = "none";
  if (document.getElementById("otpError")) {
    document.getElementById("otpError").style.display = "none";
  }

  if (tabName === "login") {
    tabShowLogin.classList.add("active");
    tabShowSignup.classList.remove("active");
    loginForm.classList.add("active");
    signupForm.classList.remove("active");
    if (otpForm) otpForm.style.display = "none";
    loginForm.style.display = "flex";
  } else {
    tabShowLogin.classList.remove("active");
    tabShowSignup.classList.add("active");
    loginForm.classList.remove("active");
    signupForm.classList.add("active");
    signupForm.style.display = "flex";
    if (otpForm) otpForm.style.display = "none";
  }
};

// API POST Login request
async function handleLogin(e) {
  e.preventDefault();
  const emailInput = document.getElementById("loginEmail");
  const passwordInput = document.getElementById("loginPassword");
  const errorBox = document.getElementById("loginError");
  const submitBtn = document.getElementById("loginSubmitBtn");

  const email = emailInput.value.trim();
  const password = passwordInput.value;

  // Visual loading state
  errorBox.style.display = "none";
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Connecting to API...';

  try {
    const response = await fetch(`${BACKEND_URL}/api/auth/login`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ email, password })
    });

    const data = await response.json();

    if (response.ok && data.success) {
      saveSession({
        email: data.data.user.email,
        name: data.data.user.name,
        token: data.data.token
      });
      showToast("Signed In Successfully via API!", "success");
      setTimeout(() => window.location.href = "index.html", 1000);
    } else {
      errorBox.style.display = "flex";
      document.querySelector("#loginError .error-text").textContent = data.message || "Invalid credentials.";
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i> Sign In';
    }
  } catch (error) {
    console.warn("Network Error during API login, using fallback:", error);
    simulateLocalSession(email, password, submitBtn);
  }
}

// API POST Register request
async function handleSignup(e) {
  e.preventDefault();
  const nameInput = document.getElementById("signupName");
  const emailInput = document.getElementById("signupEmail");
  const passwordInput = document.getElementById("signupPassword");
  const errorBox = document.getElementById("signupError");
  const submitBtn = document.getElementById("signupSubmitBtn");

  const name = nameInput.value.trim();
  const email = emailInput.value.trim();
  const password = passwordInput.value;

  errorBox.style.display = "none";
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Registering on API...';

  try {
    const response = await fetch(`${BACKEND_URL}/api/auth/register`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ 
        name, 
        email, 
        password,
        phone: "9" + Math.floor(100000000 + Math.random() * 900000000) // Dummy valid phone number for register schema
      })
    });

    const data = await response.json();

    if (response.ok && data.success) {
      registeredEmail = email;
      showToast("Account Created! Please check email for OTP verification code.", "success");
      
      // Hide signup form and display OTP form
      document.getElementById("signupForm").style.display = "none";
      document.getElementById("otpForm").style.display = "flex";
    } else {
      errorBox.style.display = "flex";
      document.querySelector("#signupError .error-text").textContent = data.message || "Registration failed.";
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="fa-solid fa-user-plus"></i> Create Account';
    }
  } catch (error) {
    console.warn("Network Error during API registration, using fallback:", error);
    simulateLocalRegistration(email, name, password, submitBtn);
  }
}

// API POST OTP verification request
async function handleOTP(e) {
  e.preventDefault();
  const otpCode = document.getElementById("otpCode").value.trim();
  const errorBox = document.getElementById("otpError");
  const submitBtn = document.getElementById("otpSubmitBtn");

  errorBox.style.display = "none";
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Verifying...';

  try {
    const response = await fetch(`${BACKEND_URL}/api/auth/verify-email`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ email: registeredEmail, otp: otpCode })
    });

    const data = await response.json();

    if (response.ok && data.success) {
      showToast("Email verified successfully! You can now sign in.", "success");
      
      // Clean up forms and switch to login tab
      document.getElementById("otpForm").style.display = "none";
      document.getElementById("signupForm").reset();
      document.getElementById("signupSubmitBtn").disabled = false;
      document.getElementById("signupSubmitBtn").innerHTML = '<i class="fa-solid fa-user-plus"></i> Create Account';
      
      switchTab("login");
    } else {
      errorBox.style.display = "flex";
      document.querySelector("#otpError .error-text").textContent = data.message || "Invalid or expired OTP code.";
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verify & Activate Account';
    }
  } catch (error) {
    console.error("Error during email verification:", error);
    errorBox.style.display = "flex";
    document.querySelector("#otpError .error-text").textContent = "Connection error. Please try verification again.";
    submitBtn.disabled = false;
    submitBtn.innerHTML = '<i class="fa-solid fa-circle-check"></i> Verify & Activate Account';
  }
}

// API POST Resend OTP request
async function handleResendOTP(e) {
  e.preventDefault();
  if (!registeredEmail) {
    showToast("Register an account first.", "error");
    return;
  }

  showToast("Resending verification code...", "info");

  try {
    const response = await fetch(`${BACKEND_URL}/api/auth/resend-otp`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ email: registeredEmail })
    });

    const data = await response.json();

    if (response.ok && data.success) {
      showToast("A new OTP code has been dispatched to your email address.", "success");
    } else {
      showToast(data.message || "Failed to resend verification code.", "error");
    }
  } catch (error) {
    console.error("Error resending OTP:", error);
    showToast("Network error. Failed to resend verification code.", "error");
  }
}


// Save authentication details to LocalStorage
function saveSession(user) {
  localStorage.setItem("currentUser", JSON.stringify(user));
}

// Helper to mock local sign in when testing with custom emails
function simulateLocalSession(email, password, button) {
  setTimeout(() => {
    // Basic password validation
    if (password.length < 4) {
      document.getElementById("loginError").style.display = "flex";
      document.querySelector("#loginError .error-text").textContent = "Password must be at least 4 characters.";
      button.disabled = false;
      button.innerHTML = '<i class="fa-solid fa-right-to-bracket"></i> Sign In';
      return;
    }

    const mockName = email.split("@")[0].replace(/[._-]/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    saveSession({
      email: email,
      name: mockName,
      token: "mock-token-" + Math.random().toString(36).substr(2)
    });

    showToast("Signed In (Local Session Saved)!", "success");
    setTimeout(() => window.location.href = "index.html", 1000);
  }, 800); // Small delay to feel realistic
}

// Helper to mock local sign up
function simulateLocalRegistration(email, name, password, button) {
  setTimeout(() => {
    saveSession({
      email: email,
      name: name,
      token: "mock-token-reg-" + Math.random().toString(36).substr(2)
    });

    showToast("Account Created Successfully!", "success");
    setTimeout(() => window.location.href = "index.html", 1000);
  }, 800);
}

// Mock Social Login Trigger
window.socialLogin = function(provider) {
  showToast(`Initiating authentication via ${provider}...`, "info");
  setTimeout(() => {
    saveSession({
      email: `social.user@${provider.toLowerCase()}.com`,
      name: `${provider} Test User`,
      token: `social-token-${provider.toLowerCase()}-${Math.random().toString(36).substr(2)}`
    });
    showToast(`Logged in successfully via ${provider}!`, "success");
    setTimeout(() => window.location.href = "index.html", 1000);
  }, 1000);
};

// Toast Notifications Helper
function showToast(message, type = "success") {
  const toastContainer = document.getElementById("toastContainer");
  const toast = document.createElement("div");
  toast.className = `toast toast-${type}`;
  
  let icon = "fa-circle-check";
  if (type === "error") icon = "fa-circle-xmark";
  if (type === "info") icon = "fa-circle-info";

  toast.innerHTML = `<i class="fa-solid ${icon}"></i> <span>${message}</span>`;
  toastContainer.appendChild(toast);

  // Auto remove
  setTimeout(() => {
    toast.style.animation = "slideIn 0.3s ease reverse forwards";
    setTimeout(() => {
      toast.remove();
    }, 300);
  }, 3500);
}
