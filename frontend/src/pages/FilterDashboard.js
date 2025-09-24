import { useSelector } from "react-redux";
import React, { useEffect, useState } from "react";
// @mui
import { styled } from '@mui/material/styles';
import { Button, CircularProgress, FormControl, Grid, InputLabel, MenuItem, Select, Stack, Typography } from "@mui/material";
import DeleteIcon from '@mui/icons-material/Delete';
import SendIcon from '@mui/icons-material/Send';
import FilterAltIcon from '@mui/icons-material/FilterAlt';
import { getSituationOptions, getStateOptions, getMarketplaceOptions, getProductBrandOptions, getProductCategoryOptions } from '../services/report/optionsService';

const StyledContent = styled('div')(() => ({
  width: '30vh',
  minHeight: '100vh',
  display: 'flex',
  flexDirection: 'column',
  marginLeft: 12,
  marginRight: 12,
  padding: 12,
}));

export default function FilterDashboard({ data = [], fnGetData }) {

  const [situationOptions, setsituationOptions] = useState([])
  const [stateOptions, setStateOptions] = useState([])
  const [marketplaceOptions, setMarketplaceOptions] = useState([])
  const [productBrandOptions, setProductBrandOptions] = useState([])
  const [productCategoryOptions, setProductCategoryOptions] = useState([])
  const [loading, setLoading] = useState(true);

  const currentFilter = useSelector((state) => state.filter.currentFilter)

  const [situation, setSelectedSituation] = useState(currentFilter.situation)
  const [state, setSelectedState] = useState(currentFilter.state)
  const [marketplace, setSelectedMarketplace] = useState(currentFilter.marketplace)
  const [productBrand, setSelectedBrand] = useState(currentFilter.productBrand)
  const [productCategory, setSelectedCategory] = useState(currentFilter.productCategory)

  const handleSelectedSituation = (event) => {
    setSelectedSituation(event.target.value);
  };

  const handleSelectedState = (event) => {
    setSelectedState(event.target.value);
  };

  const handleSelectedMarketplace = (event) => {
    setSelectedMarketplace(event.target.value);
  };

  const handleSelectedProductBrand = (event) => {
    setSelectedBrand(event.target.value);
  };

  const handleSelectedProductCategory = (event) => {
    setSelectedCategory(event.target.value);
  };

  const getOptions = async () => {
    setLoading(true)
    const situationOptions = await getSituationOptions()
    const stateOptions = await getStateOptions()
    const marketplaceOptions = await getMarketplaceOptions()
    const productBrandOptions = await getProductBrandOptions()
    const productCategoryOptions = await getProductCategoryOptions()

    setsituationOptions(situationOptions.data)
    setStateOptions(stateOptions.data)
    setMarketplaceOptions(marketplaceOptions.data)
    setProductBrandOptions(productBrandOptions.data)
    setProductCategoryOptions(productCategoryOptions.data)
    setLoading(false)
  }

  const sendData = () => {
    fnGetData({ situation, state, marketplace, productBrand, productCategory })
  }

  const clearState = () => {
    setSelectedSituation('Atendido')
    setSelectedState(['None'])
    setSelectedMarketplace(['None'])
    setSelectedBrand(['None'])
    setSelectedCategory(['None'])
  }

  useEffect(() => {
    getOptions()
  }, [])

  return (
    <>
      <StyledContent className="width-30vh">
        <Typography variant="h4">
          <FilterAltIcon /> Filtros
        </Typography>
        <Stack>
          {loading ?
            <Stack alignItems="center">
              <CircularProgress size={'50px'} style={{ marginBottom: '15px', marginTop: '10px' }} color="success" />
              <CircularProgress size={'50px'} style={{ marginBottom: '15px', marginTop: '10px' }} color="success" />
              <CircularProgress size={'50px'} style={{ marginBottom: '15px', marginTop: '10px' }} color="success" />
              <CircularProgress size={'50px'} style={{ marginBottom: '15px', marginTop: '10px' }} color="success" />
              <CircularProgress size={'50px'} style={{ marginBottom: '15px', marginTop: '10px' }} color="success" />
            </Stack>
            :
            <>
              <FormControl sx={{ mb: 3 }}>
                <InputLabel id="select-label-situation">Status</InputLabel>
                <Select
                  labelId="select-label-situation"
                  id="select-situation"
                  value={situation}
                  label="Status"
                  onChange={handleSelectedSituation}
                >
                  <MenuItem value={'None'}>Todos</MenuItem>
                  {situationOptions.map((situation, key) => <MenuItem key={key} value={situation.value}>{situation.description}</MenuItem>
                  )}
                </Select>
              </FormControl><FormControl sx={{ mb: 3 }}>
                <InputLabel id="select-label-state">Estados</InputLabel>
                <Select
                  labelId="select-label-state"
                  id="select-state"
                  value={state}
                  label="Estados"
                  multiple
                  onChange={handleSelectedState}
                >

                  <MenuItem value={'None'}>Todos</MenuItem>
                  {stateOptions.map((state, key) => <MenuItem key={key} value={state.value}>{state.description}</MenuItem>
                  )}
                </Select>
              </FormControl><FormControl sx={{ mb: 3 }}>
                <InputLabel id="select-label-marketplace">Marketplaces</InputLabel>
                <Select
                  labelId="select-label-marketplace"
                  id="select-marketplace"
                  value={marketplace}
                  label="Marketplaces"
                  multiple
                  onChange={handleSelectedMarketplace}
                >
                  <MenuItem value={'None'}>Todos</MenuItem>
                  {marketplaceOptions.map((marketplace, key) => <MenuItem key={key} value={marketplace.marketplace}>{marketplace.marketplace}</MenuItem>
                  )}
                </Select>
              </FormControl><FormControl sx={{ mb: 3 }}>
                <InputLabel id="select-label-productBrand">Marcas dos Produtos</InputLabel>
                <Select
                  labelId="select-label-productBrand"
                  id="select-productBrand"
                  value={productBrand}
                  label="Marcas dos Produtos"
                  multiple
                  onChange={handleSelectedProductBrand}
                >
                  <MenuItem value={'None'}>Todos</MenuItem>
                  <MenuItem value={''}><CircularProgress color="success" /></MenuItem>
                  {productBrandOptions.map((brand, key) => <MenuItem key={key} value={brand.brand}>{brand.brand}</MenuItem>
                  )}
                </Select>
              </FormControl><FormControl sx={{ mb: 3 }}>
                <InputLabel id="select-label-productCategory">Categorias dos Produtos</InputLabel>
                <Select
                  labelId="select-label-productCategory"
                  id="select-productCategory"
                  value={productCategory}
                  label="Categorias dos Produtos"
                  multiple
                  onChange={handleSelectedProductCategory}
                >
                  <MenuItem value={'None'}>Todos</MenuItem>
                  {productCategoryOptions.map((category, key) => <MenuItem key={key} value={category.category}>{category.category}</MenuItem>
                  )}
                </Select>
              </FormControl>
            </>
          }
        </Stack>
        <Grid
          container
          direction="row"
          display="contents"
          spacing={2}
        >
          <Button onClick={() => clearState()} sx={{ mb: 1 }} variant="outlined" color="success" startIcon={<DeleteIcon />}>
            Limpar Filtros
          </Button>
          <Button onClick={() => sendData()} variant="contained" color="success" endIcon={<SendIcon />}>
            Filtrar
          </Button>
        </Grid>
      </StyledContent>
    </>
  )
}