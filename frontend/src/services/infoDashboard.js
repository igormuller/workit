import { get } from "../utils/axios"

export const getLastSearch = async () => {
    try {
      const response = await get('/last-search');
      return response;
    } catch (error) {
      return error.response;
    }
  };