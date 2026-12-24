'use strict';
const correo = document.getElementById('loginEmail');
const correoAyuda = document.getElementById('loginEmailHelp');
const clave = document.getElementById('loginPass');
const claveAyuda = document.getElementById('loginPassHelp');
const claveNueva = document.getElementById('registerPassword');
const claveNuevaAyuda = document.getElementById('passwordHelp');
const fuerte = (s) => s.length >= 10 && /[A-Z]/.test(s) && /[a-z]/.test(s) && /\d/.test(s);
correo?.addEventListener('input', () => {
  const valido = correo.validity.valid;
  correoAyuda.textContent = !correo.value ? 'Ingresa tu correo.' : valido ? 'Formato de correo correcto.' : 'Revisa el formato del correo.';
  correo.classList.toggle('is-invalid', !!correo.value && !valido);
});
clave?.addEventListener('input', () => {
  claveAyuda.textContent = clave.value ? 'Contraseña ingresada. El servidor verificará si corresponde a la cuenta.' : 'Ingresa tu contraseña.';
});
claveNueva?.addEventListener('input', () => {
  const ok = fuerte(claveNueva.value);
  claveNuevaAyuda.textContent = ok ? 'La contraseña cumple los requisitos mínimos.' : 'Usa 10+ caracteres, mayúscula, minúscula y número.';
  claveNueva.classList.toggle('is-invalid', !!claveNueva.value && !ok);
});
document.getElementById('registerForm')?.addEventListener('submit', (ev) => {
  if (!fuerte(claveNueva.value)) { ev.preventDefault(); claveNueva.focus(); claveNuevaAyuda.textContent='La contraseña no cumple los requisitos.'; }
});
document.getElementById('loginForm')?.addEventListener('submit', (ev) => {
  if (!correo.validity.valid || !clave.value) {ev.preventDefault(); correo.reportValidity();}
});
document.querySelectorAll('.quantity-input').forEach(el => el.addEventListener('input', () => {
 const n=Number(el.value), max=Number(el.max);
 el.setCustomValidity(!Number.isInteger(n)||n<1||n>max?'Ingresa una cantidad válida dentro del inventario.':'');
}));
document.getElementById('checkoutForm')?.addEventListener('submit',ev=>{
 if(!confirm('¿Confirmar el pedido? Esta acción descontará el inventario.'))ev.preventDefault();
});
