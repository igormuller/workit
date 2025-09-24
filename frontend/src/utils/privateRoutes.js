import { useDispatch, useSelector } from 'react-redux';
import { Navigate, Outlet, useNavigate } from 'react-router-dom';
import { logoutUser } from '../store/reducers/auth';
import { getUrlPathName } from './helpers';


const PrivateRoute = () => {
  const { isLoggedIn, currentUser } = useSelector((state) => state.auth);
  const dispatch = useDispatch()
  const navigate = useNavigate()

  if (currentUser.active === 0) {
    dispatch(logoutUser())
    navigate('/inactivated/customer')
  }

  if (!isLoggedIn) {
    return (<Navigate to="/login" />)
  }

  if (currentUser.first_access === 1) {
    if (getUrlPathName() === "/first/access") return (<Outlet />)
    return (<Navigate to="/first/access" />)
  }

  if (getUrlPathName() === "/first/access" && currentUser.first_access === 0) {
    return (<Navigate to="/" />)
  }

  return (<Outlet />)
};

export default PrivateRoute;
