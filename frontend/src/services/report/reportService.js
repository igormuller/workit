import { get } from "../../utils/axios"

export const convertParamObjectToString = (object) => {
  let string = '';
  Object.keys(object).forEach((index) => {
    if (
      object[index] !== '' &&
      object[index] !== null &&
      typeof object[index] !==  'undefined' && 
      object[index] !== 'None' &&
      object[index][0] !== 'None'
    )
    {
      string += `${index}=${object[index]}&`
    }
  })

  return string
}

export const getReportBilling = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/billing', params);
    return response;
  } catch (error) {
    return error.response;
  }
};

export const getReportBillingState = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/billing-state', params)
    return response
  } catch (error) {
    return error.response
  }
};

export const getReportRequestState = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/request-state', params)
    return response
  } catch (error) {
    return error.response
  }
};

export const getReportRequestByMarketplace = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/request-marketplace', params)
    return response
  } catch (error) {
    return error.response
  }
};

export const getReportRequestByProductCategory = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/request-product-category', params)
    return response
  } catch (error) {
    return error.response
  }
};

export const getSalesCard = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/sales-card', params)
    return response
  } catch (error) {
    return error.response
  }
};

export const getBillingCard = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try {
    const response = await get('/report/billing-card', params)
    return response
  } catch (error) {
    return error.response
  }
}

export const getAverageTickerCard = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try{
    const response = await get('/report/average-ticket-card', params)
    return response
  } catch (error) {
    return error.response
  }
}

export const getYearsLineGraphic = async (filter = []) => {
  const params = convertParamObjectToString(filter)
  try{
    const response = await get('/report/years-line-graphic', params)
    return response
  } catch (error) {
    return error.response
  }
}