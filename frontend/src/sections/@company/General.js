// @mui
import {
  Container,
  Box,
  TextField,
  FormControl,
} from '@mui/material';

export default function General({data}) {

  const {
    owner_code,
    company_name,
    fantasy_name,
    email,
    apiKey,
    // image,
    // municipal_code,
    // state_code,
    created_at
  } = data

  const dateCreatedAt = new Date(created_at)

  return (
    <>
      <Container>
        <Box component='form' sx={{ width: '100%' }}>
          <FormControl fullWidth sx={{m:1}} variant='filled'>
            <TextField id="outlined-basic" label="CNPJ" value={owner_code} disabled />
          </FormControl>

          <FormControl fullWidth sx={{m:1}}>
            <TextField id="outlined-basic" label="Razão Social" value={company_name} disabled />
          </FormControl>

          <FormControl fullWidth sx={{m:1}}>
            <TextField id="outlined-basic" label="Nome Fantasia" value={fantasy_name} disabled />
          </FormControl>

          <FormControl fullWidth sx={{m:1}}>
            <TextField id="outlined-basic" label="E-mail" value={email} disabled />
          </FormControl>          

          <FormControl fullWidth sx={{m:1}}>
            <TextField id="outlined-basic" label="Api Key" value={apiKey} disabled />
          </FormControl>        

          <FormControl fullWidth sx={{m:1}}>
            <TextField id="outlined-basic" label="Data de Criação" value={`${dateCreatedAt.getUTCDay()}/${dateCreatedAt.getMonth() + 1}/${dateCreatedAt.getFullYear()} ${dateCreatedAt.getUTCHours()}:${dateCreatedAt.getUTCMinutes()}:${dateCreatedAt.getUTCSeconds()}`} disabled />
          </FormControl>        
        </Box>
      </Container>
    </>
  );
}
