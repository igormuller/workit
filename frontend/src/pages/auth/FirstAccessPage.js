import { useSelector } from 'react-redux';
import { Helmet } from 'react-helmet-async';
// @mui
import { styled } from '@mui/material/styles';
import { Container, Typography } from '@mui/material';
// sections
import Logo from '../../components/logo';
import { FirstAccessForm } from '../../sections/auth/first_access';

const StyledRoot = styled('div')(({ theme }) => ({
  [theme.breakpoints.up('md')]: {
    display: 'flex',
  },
}));

const StyledContent = styled('div')(({ theme }) => ({
  maxWidth: 480,
  margin: 'auto',
  minHeight: '100vh',
  display: 'flex',
  justifyContent: 'center',
  flexDirection: 'column',
  padding: theme.spacing(12, 0),
}));

export default function FirstAccessPage() {
  const {currentUser} = useSelector((state) => state.auth);
  return (
    <>
      <Helmet>
        <title> Redefinir a Senha de Primeiro Acesso | Login | IntegraDash  </title>
      </Helmet>

      <StyledRoot>
        <Logo
          sx={{
            position: 'fixed',
            top: { xs: 16, sm: 24, md: 40 },
            left: { xs: 16, sm: 24, md: 40 },
          }}
        />

        <Container maxWidth="sm">
          <StyledContent>
            <Typography variant="h4" gutterBottom>
              Primeiro Acesso
            </Typography>

            <Typography variant="body1" sx={{ mt: 2 }}>
              {currentUser.name},
            </Typography>

            <Typography variant="body1" sx={{ mb: 5 }}>
              Por motivos de segurança, no primeiro acesso é obrigatório a troca da senha:
            </Typography>

            <FirstAccessForm />

          </StyledContent>
        </Container>
      </StyledRoot>
    </>
  );
}