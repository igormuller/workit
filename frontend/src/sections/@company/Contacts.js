// @mui
import {
    Container,
    Box,
    TextField,
    FormControl,
  } from '@mui/material';
  
  export default function Contacts({ data }) {
  
    const {
      nickname,
      email,
      phone,
    } = data

    return (
      <>
        <Container>
          <Box component='form' sx={{ width: '100%' }}>
            <FormControl fullWidth sx={{ m: 1 }}>
              <TextField id="outlined-basic" label="Nome" variant="outlined" value={nickname} disabled />
            </FormControl>
  
            <FormControl fullWidth sx={{ m: 1 }}>
              <TextField id="outlined-basic" label="E-mail" variant="outlined" value={email} disabled />
            </FormControl>
  
            <FormControl fullWidth sx={{ m: 1 }}>
              <TextField id="outlined-basic" label="Telefone" variant="outlined" value={phone} disabled />
            </FormControl>
          </Box>
        </Container>
      </>
    );
  }
  