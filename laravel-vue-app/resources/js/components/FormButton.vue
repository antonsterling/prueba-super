<script setup>
const props = defineProps({
  texto: {
    type: String,
    required: false,
  },
  color: {
    type: String,
    default: 'principal', // 'principal' o 'secundario'
  },
  tipo: {
    type: String,
    default: 'submit',  // Cambiado a 'submit' para que funcione en formularios
  },
  disabled: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['click']);

function handleClick(event) {
  emit('click', event);
}
</script>

<template>
  <button
    :type="tipo"
    :class="['boton', `boton--${color}`]"
    :disabled="disabled"
    @click="handleClick"
  >
    <slot>{{ texto }}</slot>
  </button>
</template>

<style scoped>
.boton {
  padding: 0.6rem 0.6rem;
  font-size: 0.9rem;
  font-weight: 600;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  transition: background-color 0.3s ease;
  width: max-content;
  display: flex;
  align-items: flex-end;
  gap: 5px;
}

.boton--principal {
  background-color: var(--color-principal);
}

.boton--principal:hover {
  background-color: var(--color-principal-hover);
}

.boton--secundario {
  background-color: var(--color-secundario);
}

.boton--secundario:hover {
  background-color: var(--color-secundario-hover);
}

.boton:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}
</style>
