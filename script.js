(function(){
  const yearEl = document.getElementById('year');
  if(yearEl){ yearEl.textContent = new Date().getFullYear(); }

  async function fetchJSON(url, options){
    const res = await fetch(url, options);
    if(!res.ok){ throw new Error(`HTTP ${res.status}`); }
    return await res.json();
  }

  async function loadCourses(){
    try{
      const courses = await fetchJSON('../api/get_courses.php');
      const list = document.getElementById('course-list');
      const select = document.getElementById('course_id');
      if(!Array.isArray(courses)) return;
      list.innerHTML = '';
      courses.forEach(c => {
        const card = document.createElement('article');
        card.className = 'card';
        card.innerHTML = `
          <h4>${c.title}</h4>
          <p>${c.description}</p>
        `;
        list.appendChild(card);
      });
      if(select){
        select.innerHTML = '<option value="">Select a course</option>' + courses.map(c => `<option value="${c.id}">${c.title}</option>`).join('');
      }
    }catch(err){
      console.error(err);
      const list = document.getElementById('course-list');
      if(list){ list.innerHTML = '<p class="card">Failed to load courses.</p>'; }
    }
  }

  // Auth UI toggle
  function setupAuthTabs(){
    const tabLogin = document.getElementById('tab-login');
    const tabSignup = document.getElementById('tab-signup');
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');
    if(!tabLogin || !tabSignup || !loginForm || !signupForm) return;
    tabLogin.addEventListener('click', ()=>{
      tabLogin.classList.add('active');
      tabSignup.classList.remove('active');
      loginForm.style.display = '';
      signupForm.style.display = 'none';
    });
    tabSignup.addEventListener('click', ()=>{
      tabSignup.classList.add('active');
      tabLogin.classList.remove('active');
      signupForm.style.display = '';
      loginForm.style.display = 'none';
    });
  }

  async function authMe(){
    try{
      const me = await fetchJSON('../api/me.php', { credentials: 'include' });
      const state = document.getElementById('auth-state');
      const forms = document.getElementById('auth-forms');
      if(me && me.loggedIn){
        state.style.display = '';
        forms.style.display = 'none';
        state.innerHTML = `<div style="display:flex;align-items:center;justify-content:space-between;gap:8px">
          <div>
            <strong>Logged in:</strong> ${me.user.name} <span style="color:#7c8aa6">(${me.user.email})</span>
          </div>
          <button id="logout-btn" class="btn" type="button">Logout</button>
        </div>`;
        const btn = document.getElementById('logout-btn');
        btn?.addEventListener('click', async ()=>{
          await fetch('../api/logout.php', { method: 'POST', credentials: 'include' });
          await authMe();
        });
      }else{
        state.style.display = 'none';
        forms.style.display = '';
      }
    }catch(_){/* ignore */}
  }

  function handleAuthForms(){
    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');
    const loginStatus = document.getElementById('login-status');
    const signupStatus = document.getElementById('signup-status');
    if(loginForm){
      loginForm.addEventListener('submit', async (e)=>{
        e.preventDefault();
        loginStatus.textContent = 'Signing in...';
        const form = new FormData(loginForm);
        try{
          const res = await fetch('../api/login.php', { method:'POST', body: form, credentials:'include' });
          const data = await res.json();
          if(data.success){
            loginStatus.textContent = 'Logged in';
            await authMe();
          }else{
            loginStatus.textContent = data.error || 'Login failed';
          }
        }catch{ loginStatus.textContent = 'Network error'; }
      });
    }
    if(signupForm){
      signupForm.addEventListener('submit', async (e)=>{
        e.preventDefault();
        signupStatus.textContent = 'Creating account...';
        const form = new FormData(signupForm);
        try{
          const res = await fetch('../api/signup.php', { method:'POST', body: form, credentials:'include' });
          const data = await res.json();
          if(data.success){
            signupStatus.textContent = 'Account created. You are logged in.';
            await authMe();
          }else{
            signupStatus.textContent = data.error || 'Signup failed';
          }
        }catch{ signupStatus.textContent = 'Network error'; }
      });
    }
  }

  function handleEnquiry(){
    const form = document.getElementById('enquiry-form');
    if(!form) return;
    const status = document.getElementById('enquiry-status');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      status.textContent = 'Sending...';
      const formData = new FormData(form);
      try{
        const res = await fetch('../api/add_enquiry.php', { method: 'POST', body: formData });
        const data = await res.json();
        if(data && data.success){
          status.textContent = 'Thanks! We will contact you soon.';
          form.reset();
        }else{
          status.textContent = data && data.error ? data.error : 'Something went wrong.';
        }
      }catch(err){
        console.error(err);
        status.textContent = 'Network error.';
      }
    });
  }

  loadCourses();
  handleEnquiry();
  setupAuthTabs();
  handleAuthForms();
  authMe();
})();


