import { useState } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { Link, useNavigate } from 'react-router-dom';
// @mui
import { alpha } from '@mui/material/styles';
import { Box, Divider, Typography, MenuItem, Avatar, IconButton, Popover } from '@mui/material';
// services
import { logoutUser } from '../../../store/reducers/auth';
import { clearFilter } from '../../../store/reducers/filter';

// ----------------------------------------------------------------------

// const MENU_OPTIONS = [

// ];

// ----------------------------------------------------------------------

export default function AccountPopover() {
  const dispatch = useDispatch()
  const navigate = useNavigate()

  const [open, setOpen] = useState(null);

  const account = useSelector((state) => state.auth.currentUser)

  const handleOpen = (event) => {
    setOpen(event.currentTarget);
  };

  const handleClose = () => {
    setOpen(null);
  };

  const handleLogout = (event) => {
    event.preventDefault()
    dispatch(logoutUser())
    dispatch(clearFilter())
    navigate('/')
  }

  return (
    <>
      <IconButton
        onClick={handleOpen}
        sx={{
          p: 0,
          ...(open && {
            '&:before': {
              zIndex: 1,
              content: "''",
              width: '100%',
              height: '100%',
              borderRadius: '50%',
              position: 'absolute',
              bgcolor: (theme) => alpha(theme.palette.grey[900], 0.8),
            },
          }),
        }}
      >
        <Avatar src={account.picture} alt="photoURL" />
      </IconButton>

      <Popover
        open={Boolean(open)}
        anchorEl={open}
        onClose={handleClose}
        anchorOrigin={{ vertical: 'bottom', horizontal: 'right' }}
        transformOrigin={{ vertical: 'top', horizontal: 'right' }}
        PaperProps={{
          sx: {
            p: 0,
            mt: 1.5,
            ml: 0.75,
            width: 180,
            '& .MuiMenuItem-root': {
              typography: 'body2',
              borderRadius: 0.75,
            },
          },
        }}
      >
        <Box sx={{ my: 1.5, px: 2.5 }}>
          <Typography variant="subtitle2" noWrap>
            {account.name}
          </Typography>
          <Typography variant="body2" sx={{ color: 'text.secondary' }} noWrap>
            {account.email}
          </Typography>
        </Box>
        <Box sx={{ my: 1.5, px: 2.5 }}>
          <Typography variant="subtitle2" >
            Em caso de dúvidas ou qualquer outro suporte, fale conosco em nosso Whatsapp
          </Typography>
          <Typography variant="body2" sx={{ color: 'text.secondary' }} noWrap>
          <a  rel="noreferrer" target="_blank" href="https://wa.me/5511963101626?text=Olá,%20preciso%20de%20ajuda%20com%20o%20Integradash!"> +55 (11) 9 6310-1626</a>
           
          </Typography>
        </Box>


        <Divider sx={{ borderStyle: 'dashed' }} />

        <MenuItem onClick={handleLogout} sx={{ m: 1 }}>
          Sair
        </MenuItem>
      </Popover>
    </>
  );
}
