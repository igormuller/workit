import { useEffect } from 'react';
import { Outlet } from 'react-router-dom';
import { useDispatch } from 'react-redux';
// @mui
import { styled } from '@mui/material/styles';
// components
import Logo from '../../components/logo';
// utils
import { sleep } from '../../utils/helpers';
// services
import { meByAuth } from '../../services/Auth/loginService';
// store
import { loadUser } from '../../store/reducers/auth';

// ----------------------------------------------------------------------

const StyledHeader = styled('header')(({ theme }) => ({
  top: 0,
  left: 0,
  lineHeight: 0,
  width: '100%',
  position: 'absolute',
  padding: theme.spacing(3, 3, 0),
  [theme.breakpoints.up('sm')]: {
    padding: theme.spacing(5, 5, 0),
  },
}));

// ----------------------------------------------------------------------

export default function SimpleAuthenticateLayout() {
  const dispatch = useDispatch()

  const fetchMyProfile = async () => {
    const me = await meByAuth()
    dispatch(loadUser(me.data))
    await sleep(1000);
  }

  useEffect(() => {
    fetchMyProfile()
  })

  return (
    <>
      <StyledHeader>
        <Logo />
      </StyledHeader>

      <Outlet />
    </>
  );
}
