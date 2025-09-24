import { useSelector } from 'react-redux';
import { Helmet } from 'react-helmet-async';
// @mui
import { styled } from '@mui/material/styles';
import { Container, Typography } from '@mui/material';
// sections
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

export default function InactiveCustomer() {
  return (
    <>
      <Helmet>
        <title> Usuario Desativado | Login | IntegraDash  </title>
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
              Seu Usuario foi Desativado
            </Typography>

            <Typography variant="body1" sx={{ mb: 5 }}>
              Favor fazer o pagamento para dar continuidade ao Dashboard
            </Typography>

          </StyledContent>
        </Container>
      </StyledRoot>
    </>
  );
}