import React from 'react';
import {Navigate, Outlet} from 'react-router-dom';
import {useSelector} from 'react-redux';
import { getToken } from './jwt';

const PublicRoutes = () => {
  const isLoggedIn = useSelector((state) => state.auth.isLoggedIn);
  const isAuthenticated = isLoggedIn || getToken();

  return isAuthenticated ? <Navigate to="/" /> : <Outlet />;
}

export default PublicRoutes;