import PropTypes from 'prop-types';
import ReactApexChart from 'react-apexcharts';
// @mui
import { Box, Card, CardHeader } from '@mui/material';
// utils
import { fNumber } from '../../../utils/formatNumber';
// components
import { useChart } from '../../../components/chart';

// ----------------------------------------------------------------------

AppBillingStateChart.propTypes = {
  title: PropTypes.string,
  subheader: PropTypes.string,
  chartData: PropTypes.array.isRequired,
};

export default function AppBillingStateChart({ title, subheader, chartData, ...other }) {
  const chartLabels = chartData.map((i) => i.state);

  const chartSeries = chartData.map((i) => i.sum_billing);

  const chartOptions = useChart({
 
    tooltip: {
      marker: { show: false },
      y: {
        formatter: (seriesName) => fNumber(seriesName),
        title: {
          formatter: () => '',
        },
      },
    },
    plotOptions: {
      bar: { horizontal: false, barHeight: '50%', borderRadius: 2 },
    },
    xaxis: {
      categories: chartLabels,
    },
  });

  return (
    <Card {...other}>
      <CardHeader title={title} subheader={subheader} />

      <Box sx={{ mx: 3 }} dir="ltr" style={{height: 525}}>
        <ReactApexChart type="bar" series={[{ data: chartSeries }]}  options={chartOptions} height={'100%'} width={'100%'}/>
      </Box>
    </Card>
  );
}
