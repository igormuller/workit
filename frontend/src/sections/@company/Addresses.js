// @mui
import {
  Container,
  Box,
  TextField,
  FormControl,
} from '@mui/material';

export default function Addresses({ data }) {

  const {
    zip_code,
    state,
    city,
    district,
    street,
    number,
    complement,
  } = data

  return (
    <>
      <Container>
        <Box component='form' sx={{ width: '100%' }}>
          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="CEP" variant="outlined" value={zip_code} disabled />
          </FormControl>

          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="Estado" variant="outlined" value={state} disabled />
          </FormControl>

          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="Cidade" variant="outlined" value={city} disabled />
          </FormControl>

          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="Bairro" variant="outlined" value={district} disabled />
          </FormControl>

          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="Rua" variant="outlined" value={street} disabled />
          </FormControl>

          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="Número" variant="outlined" value={number} disabled />
          </FormControl>

          <FormControl fullWidth sx={{ m: 1 }}>
            <TextField id="outlined-basic" label="Complemento" variant="outlined" value={complement} disabled />
          </FormControl>
        </Box>
      </Container>
    </>
  );
}
