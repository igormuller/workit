import { get, post } from "../../utils/axios"

export const getListCustomers = async () => {
  try {
    const response = await get('/admin/customers');
    return response;
  } catch (error) {
    return error.response;
  }
};

export const getShowCustomer = async (customerId) => {
  try {
    const response = await get(`/admin/customers/${customerId}`);
    return response;
  } catch (error) {
    return error.response;
  }
};

export const inactivateCronCustomer = async (companyId) => {
  try {
    const response = await post(`admin/inactivate/company/${companyId}`);
    return response;
  } catch (error) {
    return error.response;
  }
};

export const activateCronCustomer = async (companyId) => {
  try {
    const response = await post(`admin/activate/company/${companyId}`);
    return response;
  } catch (error) {
    return error.response;
  }
};