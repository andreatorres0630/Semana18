<script setup>
import axios from 'axios'
import { ref, onMounted } from 'vue'

const productos = ref([])
const ventas = ref([])

const producto_id = ref('')
const cantidad = ref(1)

const API = 'http://127.0.0.1:8000/api'

const cargarProductos = async () => {
  const res = await axios.get(
    `${API}/productos`
  )

  productos.value = res.data
}

const cargarVentas = async () => {
  const res = await axios.get(
    `${API}/ventas`
  )

  ventas.value = res.data
}

const registrarVenta = async () => {

  try {

    await axios.post(
      `${API}/ventas`,
      {
        producto_id: producto_id.value,
        cantidad: cantidad.value
      }
    )

    alert('Venta registrada')

    producto_id.value = ''
    cantidad.value = 1

    cargarProductos()
    cargarVentas()

  } catch(error) {

    alert(
      error.response.data.mensaje
    )

  }
}

onMounted(() => {

  cargarProductos()
  cargarVentas()

})
</script>

<template>
<div class="container">
  <h1>Sistema de Ventas</h1>
  <h2>Productos</h2>
  <table border="1">
    <tr>
      <th>Nombre</th>
      <th>Precio</th>
      <th>Stock</th>
    </tr>
    <tr
    v-for="p in productos"
    :key="p.id">
    <td>{{ p.nombre }}</td>
    <td>${{ p.precio }}</td>
    <td>{{ p.stock }}</td>
  </tr>
  </table>
  <hr>
  <h2>Nueva Venta</h2>
  <form
  @submit.prevent="registrarVenta">
  <select
  v-model="producto_id">
  <option value="">
    Seleccione producto
  </option>
  <option
  v-for="p in productos"
  :key="p.id"
  :value="p.id">
  {{ p.nombre }}
</option>
</select>
<input
type="number"
v-model="cantidad"
min="1">
<button>
  Registrar Venta
</button>
</form>
<hr>
<h2>Ventas Realizadas</h2>
<table border="1">
  <tr>
    <th>Producto</th>
    <th>Cantidad</th>
    <th>Total</th>
  </tr>
  <tr
  v-for="v in ventas"
  :key="v.id">
  <td>
    {{ v.producto.nombre }}
  </td>
  
  <td>
    {{ v.cantidad }}
  </td>
  <td>
    ${{ v.total }}
  </td>
</tr>
</table>
</div>
</template>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Segoe UI',sans-serif;
}

body{
  text-align: center;
  background:#f5f3ff;
  color:#2d1b69;
}

#app{
  max-width:1000px;
  margin:auto;
  padding:30px;
  text-align:center;
}

.container{
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}

h1{
  color:#5b21b6;
  margin-bottom:25px;
  font-size:2.2rem;
  text-align: center;
}

h2{
  color:#6d28d9;
  margin:20px 0;
  text-align: center;
}

table{
  width: 80%;
  margin: 0 auto 25px auto;
  border-collapse: collapse;
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 12px rgba(0,0,0,.1);
}

th{
  background:#7c3aed;
  color:white;
  padding:15px;
}

td{
  padding:12px;
  color:#2d1b69;
  border-bottom:1px solid #ddd;
}

tr:hover{
  background:#f3e8ff;
}

form{
  width: 400px;
  margin: auto;
  background: white;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,.1);
}

select,
input{
  width:100%;
  padding:12px;
  margin-bottom:15px;
  border:2px solid #c4b5fd;
  border-radius:8px;
  color:#2d1b69;
  font-size:15px;
}

select:focus,
input:focus{
  outline:none;
  border-color:#7c3aed;
}

button{
  width:100%;
  padding:12px;
  background:#7c3aed;
  color:white;
  border:none;
  border-radius:8px;
  cursor:pointer;
  font-size:16px;
  font-weight:bold;
  transition:.3s;
}

button:hover{
  background:#5b21b6;
}

hr{
  width:80%;
  margin:30px auto;
  border:none;
  height:2px;
  background:#ddd6fe;
}

p{
  color:#2d1b69;
  text-align: center;
}

@keyframes aparecer{
  from{
    opacity:0;
    transform:translateY(15px);
  }
  to{
    opacity:1;
    transform:translateY(0);
  }
}

.container{
  animation:aparecer .5s ease;
}
</style>