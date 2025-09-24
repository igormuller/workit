import * as React from 'react';
import { useState } from 'react';
import * as Yup from 'yup';
import { useNavigate } from 'react-router-dom';
import Swal from 'sweetalert2';
// @mui
import { Box, Button, Card, CardContent, CircularProgress, List, ListItem, Step, StepLabel, Stepper, TextField } from '@mui/material';
// service
// components
import { FormikWizard } from 'formik-wizard-form';
// utils
import { maskCNPJ, unmask, maskCep, maskPhone } from '../../../utils/masks';
import * as ConsultingService from '../../../services/consulting'
import * as AuthService from '../../../services/Auth/loginService'
import { sleep } from '../../../utils/helpers';


export default function ResetForm() {
  const [finished, setFinished] = useState(false);

  const navigate = useNavigate()

  const validateApiKey = async (values) => {
    const response = await ConsultingService.validateApiKey(values.company_api_key)
    if (response.data !== true) {
      Swal.fire({
        title: 'Erro!',
        text: "Chave da API inválida, por favor revise os dados e tente novamente",
        icon: 'error',
        showCancelButton: false,
        timer: 4000
      })
      throw new Error("Chave da API inválida, por favor revise os dados e tente novamente");
    }
    return true
  }



  return (
    <Box>
      <Card>
        <CardContent>
          <FormikWizard
            initialValues={{
              company_owner_code: "",
              company_company_name: "",
              company_fantasy_name: "",
              company_api_key: "",
              company_email: "",

              address_zip_code: "",
              address_state: "",
              address_city: "",
              address_district: "",
              address_street: "",
              address_number: "",
              address_complement: "",

              user_name: "",
              user_email: "",
              password: "",
              password_confirmation: "",
              contact_phone: "",
            }}
            onSubmit={async (values) => {
              values.company_owner_code = unmask(values.company_owner_code)
              values.address_zip_code = unmask(values.address_zip_code)
              values.contact_phone = unmask(values.contact_phone)

              const response = await AuthService.register(values)
              if (response.status !== 201) {
                if (response.status !== 422) {
                  Swal.fire({
                    title: 'Algo inesperado aconteceu!',
                    text: 'Por favor revise as informações e tente novamente',
                    icon: 'error',
                    showCancelButton: false,
                    timer: 4000
                  })
                } else {
                  let message_error = 'Por favor revise as informações:<br><ol>'
                  Object.values(response.data.errors).forEach(data => {
                    message_error += `<li>${data[0]}</li>`
                  })
                  message_error += '</ol>'
                  Swal.fire({
                    title: 'Algo inesperado aconteceu!',
                    html: message_error,
                    icon: 'error',
                    showCancelButton: false,
                  })
                }
              } else {
                Swal.fire({
                  title: 'Registro Completado com sucesso!',
                  text: 'Você será redirecionado à tela de login',
                  icon: 'success',
                  showCancelButton: false,
                  timer: 4000
                }).then(() => {
                  sleep(5000)
                  navigate('/login')
                })
              }
              setFinished(true);
            }}
            validateOnChange={false}
            activeStepIndex={0}
            steps={[
              {
                component: CompanyDetails,
                beforeNext: (values, formikBag) => validateApiKey(values, formikBag),
                validationSchema: Yup.object().shape({
                  company_owner_code: Yup.string().required("CNPJ é obrigatório").min(17, 'CNPJ tem um minimo de 14 caracteres'),
                  company_company_name: Yup.string().required("Razão Social é obrigatória"),
                  company_api_key: Yup.string().required("Chave da API é obrigatória").min(15, 'Chave da API tem um minimo de 15 caracteres'),
                }),

              },
              {
                component: CompanyAddressesDetails,
                validationSchema: Yup.object().shape({
                  address_zip_code: Yup.string().required("CEP é obrigatório").min(8, 'Cep tem um minimo de 8 caracteres'),
                  address_state: Yup.string().required("Estado é obrigatório"),
                  address_city: Yup.string().required("Cidade é obrigatória"),
                  address_district: Yup.string().required("Bairro é obrigatório"),
                  address_street: Yup.string().required("Rua é obrigatório"),
                  address_number: Yup.string().required("Número é obrigatório"),
                })
              },
              {
                component: PersonalDetails,
                validationSchema: Yup.object().shape({
                  user_name: Yup.string().required("Nome do Usuário é obrigatório"),
                  user_email: Yup.string().required("Email é obrigatório").email("Por favor insira um email válido"),
                  password: Yup.string().required("Senha é obrigatória").min(8, 'Senha tem um minimo de 8 caracteres')
                    .matches(/[0-9]/, 'Password requires a number')
                    .matches(/[a-z]/, 'Senha deve conter pelo menos 1 letra minúscula')
                    .matches(/[A-Z]/, 'Senha deve conter pelo menos 1 letra maiúscula')
                    .matches(/[^\w]/, 'Senha deve conter pelo menos 1 caracter especial'),
                  password_confirmation: Yup.string().required("A confirmação da senha é obrigatória")
                    .oneOf([Yup.ref('password'), null], 'As senhas devem ser iguais'),
                }),
              },

            ]}
          >
            {({
              currentStepIndex,
              renderComponent,
              handlePrev,
              handleNext,
            }) => {
              return (
                <>
                  <Box sx={{ width: "100%", my: "1rem" }}>
                    <Stepper sx={{
                      "& .MuiStepIcon-root.Mui-completed": { color: "green" },
                      "& .Mui-disabled .MuiStepIcon-root": { color: "grey" },
                      "& .MuiStepIcon-root.Mui-active": { color: "green" }
                    }} activeStep={currentStepIndex}>
                      <Step completed={currentStepIndex > 0}>
                        <StepLabel>Empresa</StepLabel>
                      </Step>
                      <Step completed={currentStepIndex > 1}>
                        <StepLabel>Endereço da Empresa</StepLabel>
                      </Step>
                      <Step completed={finished}>
                        <StepLabel>Login</StepLabel>
                      </Step>
                    </Stepper>
                  </Box>
                  <Box my="2rem">{renderComponent()}</Box>
                  <Box display="flex" justifyContent="space-between">

                    <Button
                      variant="contained"
                      type="primary"
                      color='success'
                      disabled={currentStepIndex === 0}
                      onClick={handlePrev}
                    >
                      Anterior
                    </Button>
                    <Button
                      variant="contained"
                      type="primary"
                      color='success'
                      onClick={handleNext}
                    >
                      {currentStepIndex === 2 ? "Finalizar" : "Próximo"}
                    </Button>
                  </Box>

                </>
              );
            }}
          </FormikWizard>

        </CardContent>
      </Card>

    </Box >
  )
}

export const CompanyDetails = ({ errors, values, handleChange }) => {
  const [loading, setLoading] = useState(false);

  const getDataByCNPJ = async () => {
    if (values.company_owner_code.length < 18) {
      return
    }
    const cnpj = unmask(values.company_owner_code);
    setLoading(true)
    const response = await ConsultingService.getCNPJdata(cnpj)
    if (response.status !== 200) {

      values.company_company_name = ""
      values.company_fantasy_name = ""
      values.company_email = ""

      values.address_zip_code = ""
      values.address_state = ""
      values.address_city = ""
      values.address_district = ""
      values.address_street = ""
      values.address_number = ""
      values.address_complement = ""
      if (response.data.message) {
        Swal.fire({
          title: 'Erro!',
          text: response.data.message,
          icon: 'error',
          showCancelButton: false,
          timer: 4000
        })
      } else {
        Swal.fire({
          title: 'Erro!',
          text: "Erro ao consultar o CNPJ!",
          icon: 'error',
          showCancelButton: false,
          timer: 4000
        })
      }
    } else {
      const data = response.data
      values.company_company_name = data.company_name
      values.company_fantasy_name = data.fantasy_name
      values.company_email = data.email

      values.address_zip_code = data.zipcode
      values.address_state = data.state
      values.address_city = data.city
      values.address_district = data.district
      values.address_street = data.street
      values.address_number = data.number
      values.address_complement = data.complement
    }
    setLoading(false)
  }


  return (
    <>
      {loading === true ?
        <CircularProgress />
        :
        <Box paddingBottom={2}>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              limit={14}
              id="company_owner_code"
              name="company_owner_code"
              label="CNPJ"
              onKeyUp={() => getDataByCNPJ()}
              value={maskCNPJ(values.company_owner_code)}
              inputProps={{ maxLength: 18 }}
              onChange={handleChange}
              error={!!errors.company_owner_code}
              helperText={errors.company_owner_code}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="company_company_name"
              name="company_company_name"
              label="Razão Social"
              value={values.company_company_name}
              onChange={handleChange}
              error={!!errors.company_company_name}
              helperText={errors.company_company_name}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="company_fantasy_name"
              name="company_fantasy_name"
              label="Nome Fantasia"
              value={values.company_fantasy_name}
              onChange={handleChange}
              error={!!errors.company_fantasy_name}
              helperText={errors.company_fantasy_name}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="company_api_key"
              name="company_api_key"
              label="Chave da API"
              value={values.company_api_key}
              onChange={handleChange}
              error={!!errors.company_api_key}
              helperText={errors.company_api_key}
            />
          </Box>

        </Box>
      }

    </>

  );
};

export const CompanyAddressesDetails = ({ errors, values, handleChange }) => {
  const [loading, setLoading] = useState(false);


  const getDataByCEP = async () => {
    if (values.address_zip_code.length < 9) {
      return
    }
    const cep = unmask(values.address_zip_code);
    setLoading(true)
    const response = await ConsultingService.getCEPdata(cep)
    if (response.status === 200 && response.data.length !== 0) {
      const data = response.data
      values.address_zip_code = data.zipcode
      values.address_state = data.state
      values.address_city = data.city
      values.address_district = data.district
      values.address_street = data.street
      values.address_number = ""
      values.address_complement = ""
    } else {
      values.address_state = ""
      values.address_city = ""
      values.address_district = ""
      values.address_street = ""
      values.address_number = ""
      values.address_complement = ""
      Swal.fire({
        title: 'Erro!',
        text: "CEP inválido, por favor revise o campo e tente novamente",
        icon: 'error',
        showCancelButton: false,
        timer: 4000
      })
    }

    setLoading(false)
  }

  return (
    <>
      {loading === true ?
        <CircularProgress />
        :
        <>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              limit={8}
              id="address_zip_code"
              name="address_zip_code"
              inputProps={{ maxLength: 9 }}
              onKeyUp={() => getDataByCEP()}
              label="CEP"
              value={maskCep(values.address_zip_code)}
              onChange={handleChange}
              error={!!errors.address_zip_code}
              helperText={errors.address_zip_code}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="address_state"
              name="address_state"
              label="Estado/UF"
              value={values.address_state}
              onChange={handleChange}
              error={!!errors.address_state}
              helperText={errors.address_state} />

          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="address_city"
              name="address_city"
              label="Cidade"
              value={values.address_city}
              onChange={handleChange}
              error={!!errors.address_city}
              helperText={errors.address_city}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="address_district"
              name="address_district"
              label="Bairro"
              value={values.address_district}
              onChange={handleChange}
              error={!!errors.address_district}
              helperText={errors.address_district}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="address_street"
              name="address_street"
              label="Logradouro/Rua"
              value={values.address_street}
              onChange={handleChange}
              error={!!errors.address_street}
              helperText={errors.address_street}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="address_number"
              name="address_number"
              label="Número"
              value={values.address_number}
              onChange={handleChange}
              error={!!errors.address_number}
              helperText={errors.address_number}
            />
          </Box>
          <Box paddingBottom={2}>
            <TextField
              fullWidth
              id="address_complement"
              name="address_complement"
              label="Complemento"
              value={values.address_complement}
              onChange={handleChange}
              error={!!errors.address_complement}
              helperText={errors.address_complement}
            />
          </Box>
        </>
      }
    </>

  );
};


export const PersonalDetails = ({ errors, values, handleChange }) => {
  return (
    <>
      <Box paddingBottom={2}>
        <TextField
          fullWidth
          id="user_name"
          name="user_name"
          label="Nome do Usuário"
          value={values.user_name}
          onChange={handleChange}
          error={!!errors.user_name}
          helperText={errors.user_name} />
      </Box>
      <Box paddingBottom={2}>
        <TextField
          fullWidth
          id="contact_phone"
          name="contact_phone"
          label="Telefone para Contato"
          value={maskPhone(values.contact_phone)}
          onChange={handleChange}
          error={!!errors.contact_phone}
          helperText={errors.contact_phone}
        />
      </Box>
      <Box paddingBottom={2}>
        <TextField
          fullWidth
          type='email'
          id="user_email"
          name="user_email"
          label="E-mail para Acesso"
          value={values.user_email}
          onChange={handleChange}
          error={!!errors.user_email}
          helperText={errors.user_email} />
      </Box>
      <Box paddingBottom={2}>
        <TextField
          fullWidth
          type="password"
          id="password"
          name="password"
          label="Senha"
          value={values.password}
          onChange={handleChange}
          error={!!errors.password}
          helperText={errors.password} />
      </Box>
      <Box>
        <TextField
          fullWidth
          type="password"
          id="password_confirmation"
          name="password_confirmation"
          label="Confirmação de senha"
          value={values.password_confirmation}
          onChange={handleChange}
          error={!!errors.password_confirmation}
          helperText={errors.password_confirmation} />
      </Box>
      <Box>
        <List>
          <ListItem disablePadding><small>Mínimo 8 caracteres</small></ListItem>
          <ListItem disablePadding><small>Deve conter número</small></ListItem>
          <ListItem disablePadding><small>Deve conter caracter especial</small></ListItem>
          <ListItem disablePadding><small>Deve conter letra maiúscula e minúscula</small></ListItem>
        </List>
      </Box>
    </>

  );
};



