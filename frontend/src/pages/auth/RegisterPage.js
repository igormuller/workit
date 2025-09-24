import { Helmet } from 'react-helmet-async';
// @mui
import { styled } from '@mui/material/styles';
import { Container, Typography, Link } from '@mui/material';
// sections
import { RegisterForm } from '../../sections/auth/register';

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
    textAlign: 'center',
    justifyContent: 'center',
    flexDirection: 'column',
    padding: theme.spacing(12, 0),
}));

export default function RegisterPage() {

    return (
        <>
            <Helmet>
                <title> Cadastro | Login | IntegraDash </title>
            </Helmet>

            <StyledRoot>
                <Logo
                    sx={{
                        position: 'fixed',
                        top: { xs: 16, sm: 24, md: 40 },
                        left: { xs: 16, sm: 24, md: 40 },
                    }}
                />

                <Container maxWidth="MD">
                    <StyledContent>
                        <Typography variant="h4" gutterBottom>
                            Fazer Cadastro
                        </Typography>

                        <Typography variant="body1" sx={{ mb: 2 }}>
                            Preencha o formulario para realizar seu cadastro:
                        </Typography>
                 
                        <RegisterForm />
                     
                        <Link sx={{mt:2}} href="login">Efetuar o Login</Link>
                    </StyledContent>
                </Container>
            </StyledRoot>
        </>
    );
}