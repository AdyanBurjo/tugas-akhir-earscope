<script>
    import axios from 'axios';

    export default {
        data(){
            return {
                doctors: []
            }
        },
        mounted(){
        axios.get('/api/doctors')
            .then(response => {
                this.doctors = response.data;
            })
            .catch(error => {
                console.error('Error fetching doctors:', error);
            });
    }
    }
</script>

<template>
<div v-for="doctor in doctors" :key="doctor.id">
  {{ doctor.user.name }} - {{ doctor.specialization }}
</div>
</template>