import { get } from "../utils/axios"

export const getCEPdata = async (cep) => {
  try {
    const response = await get(`consulting/cep/${cep}`);
    return response;
  } catch (error) {
    return error.response;
  }
};


export const getCNPJdata = async (cnpj) => {
  try {
    const response = await get(`consulting/cnpj/${cnpj}`)

    return response
  } catch (error) {
    return error.response
  }
}

export const validateApiKey = async (apiKey) => {
  try {
    const response = await get(`consulting/apikey/${apiKey}`)

    return response
  } catch (error) {
    return error.response
  }
}