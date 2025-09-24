export const getToken = () => 
  localStorage.getItem('token');

export const getRefreshToken = () => 
  localStorage.getItem('refresh_token');

export const getExpireToken = () => 
  localStorage.getItem('expire_token');

export const setToken = (token, refreshToken, expireToken) => {
  localStorage.setItem('token', token);
  localStorage.setItem('refresh_token', refreshToken);
  localStorage.setItem('expire_token', expireToken);
}

export const removeToken = () => {
  localStorage.removeItem('token');
  localStorage.removeItem('refresh_token');
  localStorage.removeItem('expire_token');
}