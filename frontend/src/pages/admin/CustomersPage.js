import { Helmet } from 'react-helmet-async';
import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
// @mui
import {
  Card,
  Stack,
  Container,
  Typography,
  Box,
  IconButton
} from '@mui/material';
import BlockIcon from '@mui/icons-material/Block';
import VisibilityIcon from '@mui/icons-material/Visibility';
import { CheckOutlined } from '@mui/icons-material';
import { DataGrid } from '@mui/x-data-grid';
import Swal from 'sweetalert2';
import { activateCronCustomer, getListCustomers, inactivateCronCustomer } from '../../services/Admin/customer';

// ----------------------------------------------------------------------

export default function CustomersPage() {

  const navigate = useNavigate();

  const TABLE_COLUMN = [
    { field: 'owner_code', headerName: 'CNPJ', flex: 1, minWidth: 140, sortable: false },
    { field: 'company_name', headerName: 'Razão Social', flex: 1, minWidth: 140, sortable: false },
    { field: 'created_at_br', headerName: 'Data de Criação', flex: 1, minWidth: 140, sortable: false },
    { field: 'active', headerName: 'Ativo', flex: 1, minWidth: 140, sortable: false, valueGetter: (params) => {
      return params.row.active === 1 ? "Ativo" : "Inativo";
    }, },
    { field: 'action', headerName: '', flex: 1, minWidth: 140, sortable: false, 
      renderCell: (params) => {
        return (<>
          <IconButton aria-label="access" onClick={() => navigate(`/admin/customers/${params.id}`)}>
            <VisibilityIcon color='success'/>
          </IconButton>
          {params.row.active === 1 &&
            <IconButton aria-label="delete" onClick={() => inactivateCron(params.id)}>
              <BlockIcon color='error'/>
            </IconButton>
          }
          {params.row.active === 0 &&
            <IconButton aria-label="active" onClick={() => activateCron(params.id)}>
              <CheckOutlined color='primary'/>
            </IconButton>
          }
        </>)
    }}
  ];

  const [customers, setCustomers] = useState([]);

  const [loadinCustomer, setLoadinCustomer] = useState(true);

  useEffect(() => {
    getCustomers();
  }, []);

  const getCustomers = async () => {
    setLoadinCustomer(true);
    const customers = await getListCustomers();
    setCustomers(customers.data)
    setLoadinCustomer(false);
  };

  const inactivateCron =  async (company_id) => {
    const response = await inactivateCronCustomer(company_id);
    if (response.data === true) {
      Swal.fire({
        title: 'Sucesso',
        text: "Usuário Desativado com Sucesso",
        icon: 'success',
        showCancelButton: false,
        timer: 4000,
      }).then(result => result.isConfirmed ? getCustomers() : '')
      
    }
  };

  const activateCron =  async (company_id) => {
    const response = await activateCronCustomer(company_id);
    if (response.data === true) {
      Swal.fire({
        title: 'Sucesso',
        text: "Usuário Ativado com Sucesso",
        icon: 'success',
        showCancelButton: false,
        timer: 4000,
      }).then(result => result.isConfirmed ? getCustomers() : '')
      
    }
  };

  return (
    <>
      <Helmet>
        <title> Clientes | Admin | Work IT </title>
      </Helmet>

      <Container>
        <Stack direction="row" alignItems="center" justifyContent="space-between" mb={5}>
          <Typography variant="h4" gutterBottom>
            Clientes
          </Typography>
        </Stack>

        <Card>
          <Box sx={{ mx: 3, my: 2 }} dir="ltr" style={{ height: 400 }}>
            <DataGrid
              loading={loadinCustomer}
              hideFooter={'true'}
              rows={customers}
              disableColumnFilter
              columns={TABLE_COLUMN}
            />
          </Box>
        </Card>
      </Container>
    </>
  );
}
