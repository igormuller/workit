import PropTypes from 'prop-types';
import { useEffect, useState } from 'react';
import moment from 'moment';
// @antd
import dayjs from 'dayjs'
import { DatePicker, Space } from 'antd';
// @mui
import { Box } from '@mui/system';

DatePickerRanger.propTypes = {
  rangePresents: PropTypes.array
};

export default function DatePickerRanger({ value = [], rangePresents = [], fnGetRangeDates, fnGetInitDate, fnGetEndDate }) {

  const [rangeDefault, setRange] = useState([])

  const defaultRangePresents = [
    { label: 'Hoje', value: [dayjs(), dayjs()], },
    { label: 'Esta semana', value: [dayjs().weekday(0), dayjs().weekday(6)], },
    { label: 'Semana passada', value: [dayjs().weekday(0).add(-7, 'd'), dayjs().weekday(6).add(-7, 'd')], },
    { label: 'Este mês', value: [dayjs().date(1), dayjs()], },
    { label: 'Mês passado', value: [dayjs().month(dayjs().$M - 1).date(1), dayjs().date(1 - 1)], },
  ];

  const changeRangeDefaultDates = () => {
    if (rangePresents.length === 0) {
      setRange(defaultRangePresents)
    } else {
      setRange(rangePresents)
    }
  }

  useEffect(() => {
    changeRangeDefaultDates()
  }, [])

  const onChangeRangeDate = (date) => {
    let startDate = ''
    let endDate = ''
    if (date) {
      startDate = moment(date[0].$d).format('YYYY-MM-DD')
      endDate = moment(date[1].$d).format('YYYY-MM-DD')
    } else {
      startDate = ''
      endDate = ''
    }

    if (fnGetRangeDates) {
      fnGetRangeDates({
        startDate,
        endDate
      })
    } else {
      fnGetInitDate(startDate)
      fnGetEndDate(endDate)
    }
  }

  return (
    <Box sx={{ display: 'flex' }}>
      <Space direction="vertical" size={12}>
        <DatePicker.RangePicker
          defaultValue={[dayjs(), dayjs().add(-30, 'd')]}
          value={value}
          placeholder={["Data Inicial", "Data Final"]}
          presets={rangeDefault}
          format="DD/MM/YYYY"
          onChange={onChangeRangeDate}
          allowClear={false}
        />
      </Space>
    </Box>
  )
}