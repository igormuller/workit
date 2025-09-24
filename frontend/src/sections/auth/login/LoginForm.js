import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { useDispatch } from 'react-redux';
// @mui
import { Link, Stack, IconButton, InputAdornment, TextField } from '@mui/material';
import { LoadingButton } from '@mui/lab';
// components
import { toast } from 'react-toastify';
import Iconify from '../../../components/iconify';
// services
import * as AuthService from '../../../services/Auth/loginService'
import { loadUser, loginUser } from '../../../store/reducers/auth';

// ----------------------------------------------------------------------

export default function LoginForm() {
  const navigate = useNavigate();
  const dispatch = useDispatch();

  const [showPassword, setShowPassword] = useState(false);

  const [credentials, setCredentials] = useState({
    email: null,
    password: null,
  });

  const handleChange = (prop) => (event) => {
    setCredentials({ ...credentials, [prop]: event.target.value });
  };

  const handleClick = async () => {
    const response = await AuthService.loginByAuth(credentials.email, credentials.password)

    const { data } = response

    if (response.status !== 200)
    {
      toast.error(data.message);
      return;
    } 

    dispatch(loginUser(data))

    toast.success('Login com Sucesso!');

    const user = await AuthService.meByAuth();

    dispatch(loadUser(user.data))

    navigate('/dashboard/app', { replace: true });
  };

  return (
    <>
      <Stack spacing={3}>
        <TextField 
          name="email" 
          label="Endereço de Email" 
          onChange={handleChange('email')}
        />

        <TextField
          name="password"
          label="Senha"
          type={showPassword ? 'text' : 'password'}
          onChange={handleChange('password')}
          InputProps={{
            endAdornment: (
              <InputAdornment position="end">
                <IconButton onClick={() => setShowPassword(!showPassword)} edge="end">
                  <Iconify icon={showPassword ? 'eva:eye-fill' : 'eva:eye-off-fill'} />
                </IconButton>
              </InputAdornment>
            ),
          }}
        />
      </Stack>

      <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ my: 2 }}>
        <Link variant="subtitle2" underline="hover" href='forgot'>
          Esqueceu a Senha?
        </Link>
        <Link variant="subtitle2" underline="hover" href='register'>
          Cadastre-se
        </Link>
      </Stack>

      <LoadingButton fullWidth color='success' size="large" type="submit" variant="contained" onClick={handleClick}>
        Entrar
      </LoadingButton>
    </>
  );
}
