import axios from 'axios';
import store from '../store/store';
import { logoutUser } from '../store/reducers/auth';
import { getToken } from './jwt';

const intance = axios.create({
  baseURL: `${process.env.REACT_APP_BACKEND_URL}`
});

intance.interceptors.request.use(
  (request) => {
    const token = getToken()
    if (token) {
      request.headers = { ...request.headers, Authorization: `Bearer ${token}`, Accept: `application/json` };
    }
    return request;
  },
  (error) => Promise.reject(error)
);

intance.interceptors.response.use(
  (response) => response,
  (error) => {
    if (error.response.data.status === 401) {
      store.dispatch(logoutUser());
    }
    return Promise.reject(error);
  }
);

export const get = async (controller, params = null) => {
  let buildContext = controller
  
  if (params)
    buildContext += `?${params}`

  return intance.get(`${buildContext}`)
}

export const post = async (controller, params = null) => 
  intance.post(`${controller}`, params)

export const put = async (controller, params = null) => 
  intance.put(`${controller}`, params)

export const del = async (controller, params = null) => 
  intance.delete(`${controller}`, params)

export default intance;
