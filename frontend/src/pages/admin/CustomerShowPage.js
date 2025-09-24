import { Helmet } from 'react-helmet-async';
import { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import PropTypes from 'prop-types';
// @mui
import {
  Card,
  Stack,
  Container,
  Typography,
  Box,
  Tabs,
  Tab,
  CircularProgress,
} from '@mui/material';
import { getShowCustomer } from '../../services/Admin/customer';
import General from '../../sections/@company/General';
import Addresses from '../../sections/@company/Addresses';
import Contacts from '../../sections/@company/Contacts';

// ----------------------------------------------------------------------

function TabPanel(props) {
  const { children, value, index, ...other } = props;

  return (
    <div
      role="tabpanel"
      hidden={value !== index}
      id={`simple-tabpanel-${index}`}
      aria-labelledby={`simple-tab-${index}`}
      {...other}
    >
      {value === index && (
        <Box sx={{ p: 3 }}>
          <Typography>{children}</Typography>
        </Box>
      )}
    </div>
  );
}

TabPanel.propTypes = {
  children: PropTypes.node,
  index: PropTypes.number.isRequired,
  value: PropTypes.number.isRequired,
};
function a11yProps(index) {
  return {
    id: `simple-tab-${index}`,
    'aria-controls': `simple-tabpanel-${index}`,
  };
}

export default function CustomerShowPage() {
  const { id } = useParams();

  const [loading, setLoading] = useState(true);

  const [customer, setCustomer] = useState([]);

  useEffect(() => {
    getCustomers();
  }, []);

  const getCustomers = async () => {
    const customers = await getShowCustomer(id);
    setCustomer(customers.data)
    setLoading(false);
  };
  
  const [value, setValue] = useState(0);

  const handleChange = (event, newValue) => {
    setValue(newValue);
  };

  return (
    <>
      <Helmet>
        <title> Clientes | Admin | IntegraDash </title>
      </Helmet>

      <Container>
        <Stack direction="row" alignItems="center" justifyContent="space-between" mb={5}>
          <Typography variant="h4" gutterBottom>
            Clientes
          </Typography>
        </Stack>

        <Card>
          <Box sx={{ width: '100%' }}>
            {loading ?
              <CircularProgress color="inherit" />
              :
              <>
                <Box sx={{ borderBottom: 1, borderColor: 'divider' }}>
                  <Tabs value={value} onChange={handleChange} aria-label="basic tabs example">
                    <Tab label="Geral" {...a11yProps(0)} />
                    <Tab label="Endereço" {...a11yProps(1)} />
                    <Tab label="Contato" {...a11yProps(2)} />
                  </Tabs>
                </Box>
                <TabPanel value={value} index={0}>
                  <General data={customer} />
                </TabPanel>
                <TabPanel value={value} index={1}>
                  {customer.company_addresses &&
                    <Addresses data={customer.company_addresses} />
                  }
                </TabPanel>
                <TabPanel value={value} index={2}>
                  {customer.company_contacts &&
                    <Contacts data={customer.company_contacts} />
                  }
                </TabPanel>
              </>
            }
          </Box>
        </Card>
      </Container>
    </>
  );
}
