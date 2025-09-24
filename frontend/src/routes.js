import { Navigate, useRoutes } from 'react-router-dom';
// layouts
import DashboardLayout from './layouts/dashboard';
import SimpleLayout from './layouts/simple';
//
import BlogPage from './pages/BlogPage';
import UserPage from './pages/UserPage';
import ProductsPage from './pages/ProductsPage';
import DashboardAppPage from './pages/DashboardAppPage';

/** Authentication */
import LoginPage from './pages/auth/LoginPage';
import ForgotPage from './pages/auth/ForgotPage';
import ResetPage from './pages/auth/ResetPage';
import FirstAccessPage from './pages/auth/FirstAccessPage';
import InactiveCustomer from './pages/auth/InactiveCustomer';

/** Errors */
import Page404 from './pages/errors/Page404';
import Page500 from './pages/errors/Page500';

/** Middleware */
import PrivateRoute from './utils/privateRoutes';
import PublicRoutes from './utils/publicRoutes';
import SimpleAuthenticateLayout from './layouts/simpleAuthenticate/SimpleAuthenticateLayout';
import CustomersPage from './pages/admin/CustomersPage';
import CustomerShowPage from './pages/admin/CustomerShowPage';
import RegisterPage from './pages/auth/RegisterPage';

// ----------------------------------------------------------------------

export default function Router() {
  const routes = useRoutes([
    {
      path: '/',
      element: <PrivateRoute />,
      children: [
        {
          path: '/',
          element: <SimpleAuthenticateLayout />,
          children: [
            {path: '/first/access', element: <FirstAccessPage />}
          ]

        },
        {
          path: '/dashboard',
          element: <DashboardLayout />,
          children: [
            { element: <Navigate to="/dashboard/app" />, index: true },
            { path: 'app', element: <DashboardAppPage /> },
            { path: 'user', element: <UserPage /> },
            { path: 'products', element: <ProductsPage /> },
            { path: 'blog', element: <BlogPage /> },
          ],
        },
        {
          path: '/admin',
          element: <DashboardLayout />,
          children: [
            { element: <Navigate to="/admin/customers" />, index: true },
            { path: 'customers', element: <CustomersPage /> },
            { path: 'customers/:id', element: <CustomerShowPage /> },
          ],
        }
      ]
    },
    {
      path: '/',
      element: <PublicRoutes />,
      children: [
        {
          path: 'login',
          element: <LoginPage />,
        },
        {
          path: 'forgot',
          element: <ForgotPage />,
        },
        {
          path: 'register',
          element: <RegisterPage />,
        },
        {
          path: 'reset/:token',
          element: <ResetPage />,
        },
        {
          path: 'inactivated/customer',
          element: <InactiveCustomer />,
        }
      ]
    },
    {
      element: <SimpleLayout />,
      children: [
        { element: <Navigate to="/dashboard/app" />, index: true },
        { path: '404', element: <Page404 /> },
        { path: '500', element: <Page500 /> },
        { path: '*', element: <Navigate to="/404" /> },
      ],
    },
    {
      path: '*',
      element: <Navigate to="/404" replace />,
    },
  ]);

  return routes;
}
