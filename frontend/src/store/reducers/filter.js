import {createSlice} from '@reduxjs/toolkit';

const initialState = {
  apply: false,
  currentFilter: {
    startDate: '',
    endDate: '',
    situation: 'Atendido',
    state: 'None',
    marketplace: 'None',
    productBrand: 'None',
    productCategory: 'None'
  }
};

export const filterSlice = createSlice({
  name: 'filter',
  initialState,
  reducers: {
    loadFilter: (state, {payload}) => {
      state.currentFilter = payload;
    },
    apply: (state, {payload}) => {
      state.apply = payload
    },
    clearFilter: (state) => {
      state.currentFilter = {}
      state.apply = false
    }
  }
});

export const {loadFilter, apply, addFilter, clearFilter} = filterSlice.actions;

export default filterSlice.reducer;
