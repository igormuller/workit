import { useState } from 'react';
// @mui
import { Stack, TextField} from '@mui/material';
import { LoadingButton } from '@mui/lab';
import { toast } from 'react-toastify';
/** service */
import { forgotByAuth } from '../../../services/Auth/loginService';
// components
// import Iconify from '../../../components/iconify';

// ----------------------------------------------------------------------

export default function ForgotForm() {

  const [email, setEmail] = useState('');

  const [errors, setErrors] = useState({
    email: null
  })

  const setClearErrors = () => {
    setErrors({ email: null })
  }

  const handleClick = async () => {

    const response = await forgotByAuth(email)

    if (response.status !== 200) {
      setErrors(response.data.errors)
      toast.error(response.data.message)
      return;
    }

    toast.success('Email enviado com sucesso!')
    setClearErrors()
  };

  return (
      <>
      <Stack spacing={3}>
        <TextField 
          name="email" 
          label="Endereço de Email" 
          error={(errors.email)}
          helperText={errors.email}
          onChange={event => setEmail(event.target.value)} 
        />
      </Stack>

      <Stack direction="row" alignItems="center" justifyContent="space-between" sx={{ my: 2 }}>
        <LoadingButton fullWidth size="large" type="submit" variant="contained" onClick={handleClick}>
          Enviar
        </LoadingButton>
      </Stack>
    </>
  )
}