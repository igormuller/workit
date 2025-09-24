import PropTypes from 'prop-types';
import { NavLink as RouterLink } from 'react-router-dom';
import { useEffect, useState } from 'react';
// @mui
import { Box, List, ListItemText } from '@mui/material';
//
import { StyledNavItem, StyledNavItemIcon } from './styles';
import { meByAuth } from '../../services/Auth/loginService';
import { sleep } from '../../utils/helpers';


// ----------------------------------------------------------------------

NavSection.propTypes = {
  data: PropTypes.array,
};

export default function NavSection({ data = [], ...other }) {

  const [user, setUser] = useState();

  const fetchMyProfile = async () => {
    const me = await meByAuth()
    setUser(me.data)
    await sleep(1000)
  }

  useEffect(() => {
    fetchMyProfile()
  }, [])

  return (
    <Box {...other}>
      {user &&
        <List disablePadding sx={{ p: 1 }}>
          {data.map((item) => (

            item.sysadmin === true ?
              <>{user.sysadmin === 1 && <NavItem key={item.title} item={item} />}</>
              : <NavItem key={item.title} item={item} />
          ))}
        </List>
      }
    </Box>
  );
}

// ----------------------------------------------------------------------

NavItem.propTypes = {
  item: PropTypes.object,
};

function NavItem({ item }) {
  const { title, path, icon, info } = item;

  return (
    <StyledNavItem
      component={RouterLink}
      to={path}
      sx={{
        '&.active': {
          color: 'text.primary',
          bgcolor: 'action.selected',
          fontWeight: 'fontWeightBold',
        },
      }}
    >
      <StyledNavItemIcon>{icon && icon}</StyledNavItemIcon>

      <ListItemText disableTypography primary={title} />

      {info && info}
    </StyledNavItem>
  );
}
