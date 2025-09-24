import {configureStore} from "@reduxjs/toolkit";

import {createLogger} from "redux-logger";
import {authSlice} from "./reducers/auth";
import {filterSlice} from "./reducers/filter";

const store = configureStore({
  reducer: {
    auth: authSlice.reducer,
    filter: filterSlice.reducer,
  },
  middleware: (getDefaultMiddleware) => [
    ...getDefaultMiddleware().concat(createLogger())
  ]
});

export default store;
