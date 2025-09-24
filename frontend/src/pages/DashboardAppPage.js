import { Helmet } from 'react-helmet-async';
// import { faker } from '@faker-js/faker';
import { useEffect, useState } from 'react';
// @mui
// import { useTheme } from '@mui/material/styles';
import { Drawer, Grid, Container, Typography, CardHeader, Card, Stack, SpeedDial, CircularProgress } from '@mui/material';
import FilterAltOutlinedIcon from '@mui/icons-material/FilterAltOutlined';
import { DataGrid } from '@mui/x-data-grid';
import { Box } from '@mui/system';
import { Row } from 'antd';
import { useDispatch, useSelector } from 'react-redux';
import dayjs from 'dayjs';
import moment from 'moment';
import { getLastSearch } from '../services/infoDashboard';
import {
  getReportBilling,
  getReportBillingState,
  getReportRequestByMarketplace,
  getReportRequestByProductCategory,
  getReportRequestState,
  getSalesCard,
  getBillingCard,
  getAverageTickerCard,
  getYearsLineGraphic,
} from '../services/report/reportService';
// components
// import Iconify from '../components/iconify';
// sections
import {
  // AppTasks,
  // AppNewsUpdate,
  // AppOrderTimeline,
  // AppCurrentVisits,
  AppWebsiteVisits,
  // AppTrafficBySite,
  AppWidgetSummary,
  // AppCurrentSubject,
  // AppConversionRates,
  AppBillingStateChart,
  AppBillingStateChartRequest,
} from '../sections/@dashboard/app';
import DatePickerRanger from '../components/datepicker-range/DatePickerRanger';
import FilterDashboard from './FilterDashboard';
import { apply, loadFilter } from '../store/reducers/filter';

// ----------------------------------------------------------------------

export default function DashboardAppPage() {
  // const theme = useTheme();
  const account = useSelector((state) => state.auth.currentUser)

  const filterStorage = useSelector((state) => state.filter)

  const dispatch = useDispatch();

  const [reportBilling, setReportBilling] = useState([]);
  const [reportBillingState, setReportBillingState] = useState([]);
  const [reportRequestState, setReportRequestState] = useState([]);
  const [reportRequestMarketplace, setReportRequestMarketplace] = useState([]);
  const [reportRequestByProductCategory, setReportRequestByProductCategory] = useState([]);
  const [reportSalesCard, setReportSalesCard] = useState([]);
  const [reportBillingCard, setReportBillingCard] = useState([]);
  const [reportAverageTicketCard, setReportAverageTicketCard] = useState([]);
  const [lastSearch, setLastSearch] = useState([]);
  const [YearsLineGraphic, setYearsLineGraphic] = useState([]);
  const [loading, setLoading] = useState(true);

  const [openFilter, setOpenFilter] = useState(false)
  const [reload, setReload] = useState(false)

  const [filter, setFilter] = useState({
    startDate: '',
    endDate: '',
    situation: 'Atendido',
    state: ['None'],
    marketplace: ['None'],
    productBrand: ['None'],
    productCategory: ['None'],
  })

  useEffect(() => {
    setFilterDefault()
    getLastSearchData()
  }, [])

  setTimeout(() => {
    setReload(!reload)
  }, 180000)
  // 3 min


  useEffect(() => {
    setFilterStorage()
    getDataReport()
    getLastSearchData()
  }, [filter, reload])

  const setFilterDefault = () => {
    getFilterStorage()
  }

  const getLastSearchData = async () => {
    const lastSearch = await getLastSearch(filter);
    setLastSearch(lastSearch.data)
  }

  const getFilterStorage = () => {
    const { apply, currentFilter } = filterStorage

    if (apply === false) {
      setFilter({ ...filter, startDate: moment(dayjs()).startOf('month').format('YYYY-MM-DD'), endDate: moment(dayjs().add(-30, 'd')).format('YYYY-MM-DD') })
    } else {
      setFilter(currentFilter)
    }
  }

  const setFilterStorage = () => {
    dispatch(apply(true))
    dispatch(loadFilter(filter))
  }

  const getDataReport = async () => {
    if (filter.startDate === '' || filter.endDate === '') return;
    setLoading(true)


    const reportBilling = await getReportBilling(filter);
    const reportBillingState = await getReportBillingState(filter);
    const reportRequestState = await getReportRequestState(filter);
    const reportRequestMarketplace = await getReportRequestByMarketplace(filter);
    const reportRequestByProductCategory = await getReportRequestByProductCategory(filter);
    const reportSalesCard = await getSalesCard(filter);
    const reportBillingCard = await getBillingCard(filter);
    const reportAverageTicketCard = await getAverageTickerCard(filter);
    const YearsLineGraphic = await getYearsLineGraphic(filter);

    setReportBilling(reportBilling.data);
    setReportBillingState(reportBillingState.data);
    setReportRequestState(reportRequestState.data);
    setReportRequestMarketplace(reportRequestMarketplace.data);
    setReportRequestByProductCategory(reportRequestByProductCategory.data);
    setReportSalesCard(reportSalesCard.data);
    setReportBillingCard(reportBillingCard.data);
    setReportAverageTicketCard(reportAverageTicketCard.data);
    setYearsLineGraphic(YearsLineGraphic.data);
    setLoading(false)
  }

  const currencyFormatter = new Intl.NumberFormat('pt-BR', {
    style: 'currency',
    currency: 'BRL',
  });
  const setFilterDateRange = (dates) => {
    setFilter({ ...filter, startDate: dates.startDate, endDate: dates.endDate })
  }
  return (
    <>
      <Helmet>
        <title> Dashboard | IntegraDash</title>
      </Helmet>

      <Container maxWidth="xl">
        <Grid
          container
          direction="row"
          justifyContent="space-between"
          alignItems="flex-start"
        >
          <Typography variant="h4" sx={{ mb: 5 }}>
            Olá, {account.name}
          </Typography>

          <Typography variant='subtitle2'>
            Última atualização: <br />
            {lastSearch.last_search_front}
          </Typography>
        </Grid>

        <Stack spacing={3} sx={{ mb: 3 }}>
          <DatePickerRanger
            value={[dayjs(filter.startDate), dayjs(filter.endDate)]}
            fnGetRangeDates={async (dates) => setFilterDateRange(dates)}
          />
        </Stack>

        <Stack position={'fixed'} bottom={16} right={16} spacing={3} sx={{ mb: 3, zIndex: 1 }}>
          <SpeedDial
            ariaLabel="SpeedDial basic example"
            sx={{ position: 'absolute', bottom: 16, right: 16 }}
            icon={<FilterAltOutlinedIcon />}
            onClick={() => setOpenFilter(true)}
            direction={'right'}
            FabProps={{
              sx: {
                bgcolor: 'success.dark',
                '&:hover': {
                  bgcolor: 'success.dark',
                }
              }
            }}
          />
        </Stack>

        <Box
          onKeyDown={() => setOpenFilter(false)}
        >
          <Drawer
            anchor={'right'}
            variant={'temporary'}
            open={openFilter}
            onClose={() => setOpenFilter(false)}
          >
            <FilterDashboard data={filter} fnGetData={(data) => setFilter({ ...filter, situation: data.situation, state: data.state, marketplace: data.marketplace, productBrand: data.productBrand, productCategory: data.productCategory })} />
          </Drawer>
        </Box>


        <Grid container spacing={3}>


          <Grid item xs={12} sm={6} md={4}>
            {loading ?
              <Stack alignItems="center">
                <CircularProgress color="success" />
              </Stack>
              :
              <AppWidgetSummary title="Faturamento" color="success" prefix={"R$"} total={reportBillingCard.billing} icon={'ant-design:file-done-outlined'} />
            }
          </Grid>
          <Grid item xs={12} sm={6} md={4}>
            {loading ?
              <Stack alignItems="center">
                <CircularProgress color="success" />
              </Stack>
              :
              <AppWidgetSummary title="Número de Vendas" color="success" total={reportSalesCard.total_sales_card} icon={'ant-design:rise-outlined'} />
            }
          </Grid>
          <Grid item xs={12} sm={6} md={4}>
            {loading ?
              <Stack alignItems="center">
                <CircularProgress color="success" />
              </Stack>
              :
              <AppWidgetSummary title="Ticket Médio" color="success" prefix={"R$"} total={reportAverageTicketCard.average_ticket} icon={'ant-design:unordered-list-outlined'} />
            }
          </Grid>


          <Grid item xs={12} md={12} lg={12}>
            <Card>
              <CardHeader title="Análise por Marketplaces" />
              <Box sx={{ mx: 3, my: 2 }} dir="ltr" style={{ height: 400 }}>
                <DataGrid
                  hideFooter={'true'}
                  rows={reportRequestMarketplace}
                  disableColumnFilter
                  columns={[
                    { field: 'type_integration', headerName: 'Loja', description: 'Loja', flex: 1, minWidth: 140, sortable: false },
                    { field: 'billing', headerName: 'Faturamento', description: 'Faturamento', type: 'number', flex: 1, minWidth: 140, valueFormatter: ({ value }) => currencyFormatter.format(parseFloat(value)), sortable: false },
                    { field: 'total_sales', headerName: 'Vendas', description: 'Vendas', type: 'number', flex: 1, minWidth: 100, sortable: false },
                    { field: 'average_ticket', headerName: 'Ticket Médio', description: 'Ticket Médio', type: 'number', flex: 1, minWidth: 120, valueFormatter: ({ value }) => currencyFormatter.format(parseFloat(value)), sortable: false },
                  ]}
                />
              </Box>
            </Card>
          </Grid>

          <Grid item xs={12} md={12} lg={12}>
            <AppBillingStateChart title="Faturamento por Estado" chartData={reportBillingState} />
          </Grid>


          <Grid item xs={12} md={12} lg={12}>
            <AppBillingStateChartRequest title="Pedido por Estado" chartData={reportRequestState} />
          </Grid>

          <Grid item xs={12} md={12} lg={12}>
            <AppWebsiteVisits
              title="Faturamentos"
              chartLabels={YearsLineGraphic.months}
              chartData={[
                {
                  name: 'Total ano atual',
                  type: 'line',
                  fill: 'solid',
                  data: YearsLineGraphic.current_year_billing_per_month,
                },
                {
                  name: 'Total ano passado',
                  type: 'line',
                  fill: 'solid',
                  data: YearsLineGraphic.last_year_billing_per_month,
                }
              ]}
            />
          </Grid>

          <Grid item xs={12} md={12} lg={12} >
            <Card>
              <CardHeader title="Faturamento" />
              <Box sx={{ mx: 3, my: 3 }} dir="ltr" style={{ height: 400 }}>
                <DataGrid
                  hideFooter={'true'}
                  rows={reportBilling}
                  disableColumnFilter
                  columns={[
                    { field: 'state', headerName: 'Estado', description: 'Estado', flex: 1, minWidth: 70, sortable: false },
                    { field: 'sum_billing', headerName: 'Faturamento', description: 'Faturamento', type: 'number', flex: 1, minWidth: 130, valueFormatter: ({ value }) => currencyFormatter.format(parseFloat(value)), sortable: false },
                    { field: 'sum_requests', headerName: 'Pedidos', description: 'Pedidos', type: 'number', flex: 1, minWidth: 80, sortable: false },
                    { field: 'avg_billing', headerName: 'Ticket Médio', description: 'Ticket Médio', type: 'number', flex: 1, minWidth: 120, valueFormatter: ({ value }) => currencyFormatter.format(parseFloat(value)), sortable: false },
                  ]}
                />
              </Box>
            </Card>
          </Grid>

          <Grid item xs={12} md={12} lg={12}>
            <Card>
              <CardHeader title="Análise por Categoria" />
              <Box sx={{ mx: 3, my: 2 }} dir="ltr" style={{ height: 400 }}>
                <DataGrid
                  hideFooter={'true'}
                  disableColumnFilter
                  rows={reportRequestByProductCategory}
                  columns={[
                    { field: 'description', headerName: 'Categoria', description: 'Categoria', flex: 1, minWidth: 200, sortable: false, },
                    { field: 'billing', headerName: 'Faturamento', description: 'Faturamento', type: 'number', flex: 1, minWidth: 120, sortable: false, valueFormatter: ({ value }) => currencyFormatter.format(parseFloat(value)) },
                    { field: 'total_sales', headerName: 'Vendas', description: 'Vendas', type: 'number', flex: 1, minWidth: 80, sortable: false },
                    { field: 'average_ticket', headerName: 'Ticket Médio', description: 'Ticket Médio', type: 'number', flex: 1, minWidth: 120, sortable: false, valueFormatter: ({ value }) => currencyFormatter.format(parseFloat(value)) },
                  ]}
                />
              </Box>
            </Card>
          </Grid>

        </Grid>
      </Container>
    </>
  );
}
