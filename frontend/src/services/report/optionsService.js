import { get } from "../../utils/axios"

export const getSituationOptions = async () => {
  try {
    const response = await get('/options/situations');
    return response;
  } catch (error) {
    return error.response;
  }
};

export const getStateOptions = async () => {
  try {
    const response = await get('/options/states');
    return response;
  } catch (error) {
    return error.response;
  }
};

export const getMarketplaceOptions = async () => {
  try {
    const response = await get('/options/marketplaces');
    return response;
  } catch (error) {
    return error.response;
  }
};

export const getProductBrandOptions = async () => {
  try {
    const response = await get('/options/productBrands');
    return response;
  } catch (error) {
    return error.response;
  }
};

export const getProductCategoryOptions = async () => {
  try {
    const response = await get('/options/productCategories');
    return response;
  } catch (error) {
    return error.response;
  }
};