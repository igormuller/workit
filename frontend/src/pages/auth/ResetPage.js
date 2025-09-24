import { Helmet } from 'react-helmet-async';
// @mui
import { styled } from '@mui/material/styles';
import { Container, Typography, Link } from '@mui/material';
// sections
import { ResetForm } from '../../sections/auth/reset';
import Logo from '../../components/logo';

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

export default function ForgotPage() {
    return (
      <>
        <Helmet>
          <title> Redefinir a Senha | Login | IntegraDash </title>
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
                Redefinir a Senha
              </Typography>
  
              <Typography variant="body1" sx={{ mb: 5 }}>
                Preencha o formulario para trocar a senha:
              </Typography>
  
              <ResetForm />
  
              <Link href="/login">Efetuar o Login</Link>
            </StyledContent>
          </Container>
        </StyledRoot>
      </>
    );
}