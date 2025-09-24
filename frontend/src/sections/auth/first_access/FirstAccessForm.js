import { useState } from 'react';
import { useNavigate } from 'react-router-dom';
// @mui
import { IconButton, InputAdornment, Stack, TextField } from '@mui/material';
import { LoadingButton } from '@mui/lab';
// service
import * as AuthService from '../../../services/Auth/loginService'
// components
import Iconify from '../../../components/iconify';

export default function FirstAccessForm() {
  const navigate = useNavigate()

  const [values, setValues] = useState({
    newPass: null,
    confPass: null,
  });

  const [errors, setErrors] = useState({
    password: null,
    password_confirm: null,
  });

  const setClearErrors = () => {
    setErrors({
      password: null,
      password_confirm: null,
    })
  }

  const [showNewPassword, setShowNewPassword] = useState(false);
  const [showConfPassword, setShowConfPassword] = useState(false);

  const handleChange = (prop) => (event) => {
    setValues({ ...values, [prop]: event.target.value });
  };

  const handleClick = async () => {
    const response = await AuthService.firstAccessByAuth(values.newPass, values.confPass)

    if (response.status !== 200) {
      setErrors(response.data.errors)
      return;
    }

    setClearErrors()
    navigate('/')
  };

  return (
    <>
      <Stack spacing={3}>

        <TextField
          name="newPass"
          label="Nova Senha"
          type={showNewPassword ? 'text' : 'password'}
          onChange={handleChange('newPass')}
          error={(errors.password)}
          helperText={errors.password}
          InputProps={{
            endAdornment: (
              <InputAdornment position="end">
                <IconButton onClick={() => setShowNewPassword(!showNewPassword)} edge="end">
                  <Iconify icon={showNewPassword ? 'eva:eye-fill' : 'eva:eye-off-fill'} />
                </IconButton>
              </InputAdornment>
            ),
          }}
        />

        <TextField
          name="confPass"
          label="Confirmar Senha"
          type={showConfPassword ? 'text' : 'password'}
          onChange={handleChange('confPass')}
          error={(errors.password_confirm)}
          helperText={errors.password_confirm}
          InputProps={{
            endAdornment: (
              <InputAdornment position="end">
                <IconButton onClick={() => setShowConfPassword(!showConfPassword)} edge="end">
                  <Iconify icon={showConfPassword ? 'eva:eye-fill' : 'eva:eye-off-fill'} />
                </IconButton>
              </InputAdornment>
            ),
          }}
        />
      </Stack>

      <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ my: 2 }}>
        <LoadingButton fullWidth size="large" type="submit" variant="contained" onClick={handleClick}>
          Continuar
        </LoadingButton>
      </Stack>
    </>
  )
}