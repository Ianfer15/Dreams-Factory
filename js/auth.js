// La API debe ejecutarse en un servidor con PHP y MySQL. En GitHub Pages este endpoint no funciona.
const API = new URL('../backend/api/auth.php', document.currentScript.src).href;

async function postAuth(payload) {
  let response;
  try {
    response = await fetch(API, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      credentials: 'include',
      body: JSON.stringify(payload)
    });
  } catch {
    throw new Error('No se pudo conectar con el servidor. Comprueba que el backend PHP esté publicado.');
  }

  const contentType = response.headers.get('content-type') || '';
  if (!contentType.includes('application/json')) {
    throw new Error('El servidor devolvió una página HTML en vez de JSON. Si estás usando GitHub Pages, recuerda que no ejecuta PHP. Debes alojar el backend en un servidor PHP/MySQL y configurar la URL de la API.');
  }

  const data = await response.json();
  if (!response.ok) throw new Error(data.message || 'No se pudo completar la solicitud.');
  return data;
}

function showAuthMessage(form, message, isError = false) {
  const box = form.querySelector('.form-message');
  box.textContent = message;
  box.style.display = 'block';
  box.style.background = isError ? '#fbe8e8' : '#eff7e6';
  box.style.color = isError ? '#9a3030' : '#426d24';
}

const login = document.getElementById('loginForm');
if (login) login.addEventListener('submit', async event => {
  event.preventDefault();
  if (!login.reportValidity()) return;
  const button = login.querySelector('button');
  button.disabled = true;
  try {
    await postAuth({
      action: 'login',
      email: login.elements.namedItem('email').value,
      password: login.elements.namedItem('password').value
    });
    location.href = 'portal/index.html';
  } catch (error) {
    showAuthMessage(login, error.message, true);
  } finally {
    button.disabled = false;
  }
});

const register = document.getElementById('registerForm');
if (register) register.addEventListener('submit', async event => {
  event.preventDefault();
  if (!register.reportValidity()) return;
  const get = name => register.elements.namedItem(name).value;
  if (get('password') !== get('confirmPassword')) {
    showAuthMessage(register, 'Las contraseñas no coinciden.', true);
    return;
  }
  const button = register.querySelector('button');
  button.disabled = true;
  try {
    await postAuth({
      action: 'register',
      name: get('name'),
      email: get('email'),
      phone: get('phone'),
      password: get('password')
    });
    showAuthMessage(register, 'Cuenta creada. Ya puedes iniciar sesión.');
    register.reset();
  } catch (error) {
    showAuthMessage(register, error.message, true);
  } finally {
    button.disabled = false;
  }
});
