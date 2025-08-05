<script setup lang="ts">
import { ref } from 'vue'
import axios from 'axios'
import FormButton from '@/components/FormButton.vue'
import { Head } from '@inertiajs/vue3'
import Swal from 'sweetalert2'

const titulo = ref('')
const descripcion = ref('')
const estado = ref('pendiente')
const asignado_a = ref('')

// Método para enviar la tarea
const agregarTarea = async () => {
    try {
        const response = await axios.post('/tareas', {
            titulo: titulo.value,
            descripcion: descripcion.value,
            estado: estado.value,
            asignado_a: asignado_a.value,
        })


        Swal.fire({
            title: "Creada",
            text: "Tarea creada correctamente ✅",
        });
        // Limpia el formulario
        titulo.value = ''
        descripcion.value = ''
        estado.value = 'pendiente'
        asignado_a.value = ''
    } catch (error) {
        console.error(error)

        Swal.fire({
            title: "Creada",
            text: "Error al crear la tarea ❌",
        });

    }
}
</script>

<template>

    <Head title="Dashboard" />

    <div class="main-container">
        <div class="right-container">
            <img src="/logo-super-capa.png" alt="Logo" class="logo" />
            <div class="buttons-container">
                <FormButton color="principal" tipo="button">Crear Tareas</FormButton>
                <FormButton color="principal" tipo="button">Mostrar Tareas</FormButton>
            </div>
        </div>

        <form class="left-container" @submit.prevent="agregarTarea">
            <h2>Agregar Tareas</h2>

            <div class="form-group">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" v-model="titulo" />
            </div>

            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <input type="text" id="descripcion" v-model="descripcion" />
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <select id="estado" v-model="estado">
                    <option value="pendiente">Pendiente</option>
                    <option value="completada">Completada</option>
                </select>
            </div>

            <div class="form-group">
                <label for="asignado_a">Asignado a (opcional)</label>
                <input type="text" id="asignado_a" v-model="asignado_a" />
            </div>

            <FormButton color="principal">Agregar Tarea</FormButton>
        </form>
    </div>
</template>


<style scoped>
.main-container {
    display: flex;
    justify-content: center;
    align-items: flex-start;
    gap: 40px;
    padding: 40px;
    width: 100%;
    max-width: 1200px;
    margin: 0 auto;
}

.right-container {
    width: 30%;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.logo {
    max-width: 100%;
    height: auto;
    margin-bottom: 20px;
}

.left-container {
    max-width: 70%;
    min-height: 50%;
    display: flex;
    flex-direction: column;
    background-color: #f9f9f9;
    padding: 14px 20px;
    border-radius: 16px;
    box-shadow: 0 2px 10px #fdd718a2;
    border: 1px solid #fdd718a2;
}

h2 {
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 16px;
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 6px;
    font-weight: 600;
    font-size: 0.8rem;
}

input,
select {
    padding: 6px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
}

input:focus,
select:focus {
    border-color: #007bff;
    outline: none;
}

.buttons-container {
    display: flex;
    gap: 10px;
    align-items: center;
}
</style>
