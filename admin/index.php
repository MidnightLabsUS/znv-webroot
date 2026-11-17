<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>Login | Zenvy Support</title>
<link rel="icon" type="image/x-icon" href="https://static-assets.zenvysupport.com/Branding/icons/Icon-Blue-NoBG.png">

<style>
:root{
--bg:#000;
--panel:#151B24;
--line:#27303D;
--ink:#ECEEF2;
--muted:#8C96A6;
--accent:#12AE96;
--grid:#0B7A75;
color-scheme:dark;
box-sizing:border-box;
padding-top:env(safe-area-inset-top,0px);
padding-bottom:env(safe-area-inset-bottom,0px)
}
*,*::before,*::after{box-sizing:inherit}
html,body{margin:0;min-height:100%}
body{
position:relative;
display:flex;
align-items:flex-start;
justify-content:flex-end;
min-height:100vh;
padding:0 96px 0 24px;
overflow-x:hidden;
font-family:Inter,"SF Pro Text",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;
color:var(--ink);
background-color:var(--bg);
background-image:linear-gradient(var(--grid) 1px,transparent 1px),linear-gradient(90deg,var(--grid) 1px,transparent 1px);
background-size:96px 96px;
background-position:calc(100% - 1px) 0;
-webkit-font-smoothing:antialiased
}
.arc{background:#0B7A75}
.card{
position:relative;
z-index:1;
width:100%;
max-width:577px;
min-height:769px;
display:flex;
flex-direction:column;
justify-content:center;
margin-top:round(down,max(96px,calc(50vh - 384.5px)),96px);
margin-bottom:96px;
padding:44px 44px 48px;
color:var(--ink);
background:var(--bg);
border:1px solid var(--line);
border-radius:32px
}
.icon{display:flex;align-items:center;justify-content:center;min-height:72px;margin:0 auto 28px}
.icon img{display:block;width:auto;max-width:100%;height:56px}
.icon.empty{width:100%;max-width:240px;height:72px;font-size:14px;color:var(--muted);border:2px dashed var(--line);border-radius:16px}
.label{display:block;margin-bottom:8px;font-size:14px;font-weight:500;color:var(--muted)}
.wrap{position:relative;margin-bottom:20px}
.field{
width:100%;
height:52px;
padding:0 16px;
font:inherit;
font-size:16px;
color:var(--ink);
background:var(--bg);
border:1px solid var(--line);
border-radius:14px
}
.field::placeholder{color:var(--muted)}
.field:focus{outline:0;border-color:var(--accent);box-shadow:0 0 0 4px color-mix(in srgb,var(--accent) 25%,transparent)}
.wrap .field{padding-right:64px}
.eye{
position:absolute;
top:6px;
right:6px;
height:40px;
padding:0 12px;
font:inherit;
font-size:13px;
font-weight:600;
color:var(--muted);
background:transparent;
border:0;
border-radius:10px;
cursor:pointer
}
.eye:hover{color:var(--ink)}
.row{display:flex;align-items:center;justify-content:space-between;margin:4px 0 28px;font-size:14.5px;color:var(--muted)}
.row label{display:flex;align-items:center;gap:10px;cursor:pointer}
.row input{width:18px;height:18px;margin:0;accent-color:var(--accent)}
.row a{color:var(--ink);text-decoration:underline;text-decoration-color:color-mix(in srgb,var(--ink) 40%,transparent);text-underline-offset:3px}
.btn{
display:flex;
align-items:center;
justify-content:center;
gap:12px;
width:100%;
height:52px;
font:inherit;
border:0;
border-radius:999px;
cursor:pointer;
transition:transform .12s ease,background .12s ease
}
.btn:active{transform:scale(.99)}
.btn-primary{font-size:16.5px;font-weight:700;color:#fff;background:var(--accent)}
.btn-primary:hover{background:color-mix(in srgb,var(--accent) 85%,#000)}
.btn-alt{margin-bottom:12px;font-size:15.5px;font-weight:500;color:var(--ink);background:transparent;box-shadow:inset 0 0 0 1px var(--line)}
.btn-alt:hover{background:var(--bg)}
.btn-alt:last-child{margin-bottom:0}
.gicon{width:24px;height:24px;padding:3px;background:#fff;border-radius:50%}
.or{display:flex;align-items:center;gap:16px;margin:24px 0;font-size:14px;color:var(--muted)}
.or::before,.or::after{content:"";flex:1;height:1px;background:var(--line)}
.error{display:none;margin:-8px 0 18px;padding:12px 14px;color:#ff8d8d;background:#2a1010;border:1px solid #572020;border-radius:12px;font-size:14px}
.loading{opacity:.6;pointer-events:none}
@media(max-width:1000px){
body{justify-content:center;padding:0 24px;background-position:50% 0}
}
@media(max-width:560px){
.card{padding:32px 20px 36px;border-radius:26px}
}
</style>
</head>

<body>
<div class="arc" aria-hidden="true"></div>

<main class="card">
<div class="icon" id="icon">
<img id="logoImg" src="https://static-assets.zenvysupport.com/Branding/logos/Logo-Horizontal-Tagline-NoBG.png" alt="Zenvy Support">
</div>

<label class="label" for="email">Username/Email</label>
<div class="wrap">
<input class="field" id="email" type="email" placeholder="Enter your work email address" autocomplete="username">
</div>

<label class="label" for="pw">Password</label>
<div class="wrap">
<input class="field" id="pw" type="password" placeholder="Enter your password" autocomplete="current-password">
<button class="eye" id="eye" type="button">Show</button>
</div>

<div class="row">
<label>
<input id="remember" type="checkbox">
Remember me
</label>
</div>

<div class="error" id="error"></div>

<button class="btn btn-primary" id="login" type="button">Login</button>

<div class="or">Or</div>

<button class="btn btn-alt" id="google" type="button">
<svg class="gicon" viewBox="0 0 48 48">
<path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9.1 3.6l6.8-6.8C35.8 2.4 30.3 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5z"/>
<path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.4-4.1 7.1-10.1 7.1-17.5z"/>
<path fill="#FBBC05" d="M10.5 28.7a14.5 14.5 0 010-9.4l-7.9-6.1a24 24 0 000 21.6l7.9-6.1z"/>
<path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.5-5.8c-2.1 1.4-4.9 2.3-8.4 2.3-6.3 0-11.6-4.1-13.5-9.8l-7.9 6.1C6.5 42.6 14.6 48 24 48z"/>
</svg>
Login with Google
</button>

<button class="btn btn-alt" type="button">
<svg class="gicon" viewBox="0 0 256 256">
<path d="M248 208h-16V96a8 8 0 0 0 0-16h-48V48a8 8 0 0 0 0-16H40a8 8 0 0 0 0 16v160H24a8 8 0 0 0 0 16h224a8 8 0 0 0 0-16ZM216 96v112h-32V96ZM56 48h112v160h-24v-48a8 8 0 0 0-8-8H88a8 8 0 0 0-8 8v48H56Zm72 160H96v-40h32Zm-56-128a8 8 0 0 1 8-8h16a8 8 0 0 1 0 16H80a8 8 0 0 1-8-8Zm48 0a8 8 0 0 1 8-8h16a8 8 0 0 1 0 16h-16a8 8 0 0 1-8-8Zm-48 40a8 8 0 0 1 8-8h16a8 8 0 0 1 0 16H80a8 8 0 0 1-8-8Zm48 0a8 8 0 0 1 8-8h16a8 8 0 0 1 0 16h-16a8 8 0 0 1-8-8Z"/>
</svg>
SSO Login
</button>

<script>
const API="https://auth.zenvysupport.com/api/auth";
const pw=document.getElementById("pw");
const eye=document.getElementById("eye");
const error=document.getElementById("error");
const login=document.getElementById("login");

eye.onclick=()=>{
const show=pw.type==="password";
pw.type=show?"text":"password";
eye.textContent=show?"Hide":"Show";
};

function showError(msg){
error.textContent=msg;
error.style.display="block";
}

login.onclick=async()=>{
error.style.display="none";

const email=document.getElementById("email").value.trim();
const password=pw.value;
const rememberMe=document.getElementById("remember").checked;

if(!email||!password){
showError("Enter your email and password.");
return;
}

login.classList.add("loading");
login.textContent="Signing in...";

try{
const r=await fetch(`${API}/sign-in/email`,{
method:"POST",
headers:{"Content-Type":"application/json"},
credentials:"include",
body:JSON.stringify({email,password,rememberMe})
});

const d=await r.json();

if(!r.ok){
showError(d.message||"Invalid email or password.");
login.classList.remove("loading");
login.textContent="Login";
return;
}

location.href="/dashboard.html";
}catch(e){
showError("Unable to connect to the authentication server.");
login.classList.remove("loading");
login.textContent="Login";
}
};
document.getElementById("google").onclick=async()=>{
 const res=await fetch(`${API}/sign-in/social`,{
  method:"POST",
  headers:{"Content-Type":"application/json"},
  credentials:"include",
  body:JSON.stringify({
   provider:"google",
   callbackURL:"https://admin.zenvysupport.com/dashboard.html"
  })
 });
 const result=await res.json();
 if(result.error){
  alert(result.error.message);
  return;
 }
 if(result.url)location.href=result.url;
 else console.error(result);
};

document.getElementById("logoImg").onerror=()=>{
const box=document.getElementById("icon");
box.className="icon empty";
box.textContent="Image Failed To Load";
};
</script>
</body>
</html>
