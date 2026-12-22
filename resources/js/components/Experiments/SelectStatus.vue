<template>
    <select name="status" @change="change_value"  :value="selectedIndex" v-bind:class="cssClassToRender">        
        <option v-for="status of statuses" v-bind:key="status" :value="status.value">{{status.text}}</option>
    </select>
</template>
<script>
export default {
    name: 'SelectStatus',
    props: ['statuses','cssClass'],
    data() {
        console.log(this.statuses);
        return {
            selectedIndex: 0,
            cssClassToRender:this.cssClass
        };
    },
    methods: {
        change_value(event) {
            this.selectedIndex = event.target.value;
            if (this.selectedIndex > 0) {
                this.cssClassToRender = this.cssClass + ' blue-select';
            } else { 
                this.cssClassToRender = this.cssClass
            }
            this.$emit('update:selectedStatus', this.selectedIndex);
        }
    },
 
}
</script>
<style scoped>
select {    
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
    font-size: 14px;   
}
.blue-select,select option{
    color:blue;
}
select option:first-child{
    color:gray;
}

@media only screen and (max-width: 600px) {  
    .search_select{
        width:60%;
    }
}
</style>