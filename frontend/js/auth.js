(() => {
  const $ = (id) => document.getElementById(id);
  const loginForm = $("loginForm"), registerForm = $("registerForm");
  const tabs = document.querySelectorAll(".tab");
  const notice = $("notice");
  let currentPage = "login", animating = false;

  function message(text, type = "error") {
    notice.textContent = text;
    notice.className = `notice show ${type}`;
  }
  function clearMessage() { notice.textContent = ""; notice.className = "notice"; }

  async function switchForm(page) {
    if (animating || currentPage === page) return;
    animating = true; clearMessage();
    const current = currentPage === "login" ? loginForm : registerForm;
    const next = page === "login" ? loginForm : registerForm;
    try {
      if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        await current.animate([{opacity:1,transform:"translateY(0)"},{opacity:0,transform:"translateY(-8px)"}],{duration:160,easing:"ease-in"}).finished;
      }
      current.classList.add("hidden"); next.classList.remove("hidden");
      tabs.forEach(tab => tab.classList.toggle("active", tab.dataset.page === page));
      $("welcomeTitle").textContent = page === "login" ? "Welcome back!" : "Create an account";
      $("welcomeText").textContent = page === "login" ? "Enter your details to access your account." : "Fill in your details to get started.";
      currentPage = page;
      if (!window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        await next.animate([{opacity:0,transform:"translateY(8px)"},{opacity:1,transform:"translateY(0)"}],{duration:230,easing:"ease-out"}).finished;
      }
    } catch (_) { /* Keep the form usable if animation is interrupted. */ }
    finally { loginForm.classList.toggle("hidden", currentPage !== "login"); registerForm.classList.toggle("hidden", currentPage !== "register"); animating = false; }
  }
  tabs.forEach(tab => tab.addEventListener("click", () => switchForm(tab.dataset.page)));
  document.querySelectorAll("[data-switch]").forEach(link => link.addEventListener("click", e => {e.preventDefault();switchForm(link.dataset.switch)}));

  // This is a front-end demonstration. localStorage is not secure authentication.
  const USERS_KEY = "glitchlesspplg_users";
  function users() { try { return JSON.parse(localStorage.getItem(USERS_KEY) || "[]"); } catch (_) { return []; } }

  loginForm.addEventListener("submit", e => {
    e.preventDefault(); clearMessage();
    const email = $("loginEmail").value.trim().toLowerCase();
    const password = $("loginPassword").value;
    const user = users().find(item => item.email === email && item.password === password);
    if (!user) { message("Email or password is incorrect. Please register first or try again."); return; }
    const session = JSON.stringify({name:user.name,email:user.email});
    if ($("rememberMe").checked) localStorage.setItem("glitchlesspplg_session", session);
    else { sessionStorage.setItem("glitchlesspplg_session", session); localStorage.removeItem("glitchlesspplg_session"); }
    window.location.href = "pages/dashboard.html";
  });

  registerForm.addEventListener("submit", e => {
    e.preventDefault(); clearMessage();
    const name = $("fullName").value.trim();
    const email = $("registerEmail").value.trim().toLowerCase();
    const password = $("registerPassword").value;
    if (password.length < 8) { message("Password must contain at least 8 characters."); return; }
    if (password !== $("confirmPassword").value) { message("The password confirmation does not match."); return; }
    const list = users();
    if (list.some(item => item.email === email)) { message("An account with this email already exists."); return; }
    list.push({name,email,password});
    localStorage.setItem(USERS_KEY, JSON.stringify(list));
    registerForm.reset();
    message("Account created successfully. You can now sign in.", "success");
    setTimeout(() => switchForm("login"), 700);
  });

  $("forgotPassword").addEventListener("click", e => {
    e.preventDefault();
    message("Password recovery is not connected yet. Please contact your class administrator.");
  });

  if (window.Session && window.Session.get()) window.location.replace("pages/dashboard.html");
})();