import { setToken } from "../../utils/jwt"
import { get, post } from "../../utils/axios"

const {
  REACT_APP_BACKEND_CLIENT_ID,
  REACT_APP_BACKEND_CLIENT_SECRET,
  REACT_APP_BACKEND_GRANT_TYPE
} = process.env

export const loginByAuth = async (email, pass) => {
  try {
    const response = await post('oauth/token', {
      client_id: REACT_APP_BACKEND_CLIENT_ID,
      client_secret: REACT_APP_BACKEND_CLIENT_SECRET,
      grant_type: REACT_APP_BACKEND_GRANT_TYPE,
      username: email,
      password: pass
    })

    const { data } = response
  
    setToken(data.access_token, data.refresh_token, data.expires_in)
  
    return response
  } catch (error) {
    const { response } = error
    return response
  }
}

export const meByAuth = async () => {
  try {
    const response = await get('oauth/me');
    return response
  } catch (error) {
    return error.response
  }
}

export const forgotByAuth = async (mail) => {
  try {
    const response = await post('oauth/forgot', {
      email: mail
    })

    return response
  } catch (error) {
    return error.response
  }
}

export const resetByAuth = async (token, mail, pass, confPass) => {
  try {
    const response = await post('oauth/reset', {
      token,
      email: mail,
      password: pass,
      password_confirm: confPass
    })

    return response
  } catch (error) {
    return error.response
  }
}

export const firstAccessByAuth = async (pass, confPass) => {
  try {
    const response = await post('oauth/reset/first_access', {
      password: pass,
      password_confirm: confPass
    })

    return response
  } catch(error) {
    return error.response
  }
}

export const register = async (values) => {
  try {
    const response = await post(`oauth/register`, values)

    return response
  } catch(error) {
    return error.response
  }
}

export const getCompanyByCustomer = async (customerId) => {
  try {
    const response = await get(`/admin/customer/${customerId}`);
    return response;
  } catch (error) {
    return error.response;
  }
};