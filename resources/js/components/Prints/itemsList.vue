<script lang="ts" setup>
import itemsList from './itemsList.vue';
import {connectDivs,gettreeBox} from '../../libraries/lines';
</script>
<template>
<table border="1" className="tree-table">
    <tbody>
       <tr  v-for="item in itemsToRender">
            <td>
                <div className="tree-item" :id="divId(item.id)" :ref="divId(item.id)" :data-id="item.id">
                    <div>
                        <img :src="item.photo" class="item-photo" />
                        <hr/>                      
                    </div>
                    <div>
                        ({{item.id}}) {{item.title}}
                    </div>
                    <div>
                        <small>{{item.date.split('-').reverse().join('-')}}</small> <button data-id="item.id"  @click="()=>{onEditClick(item.id)}" class="edit-button">edit</button>
                    </div>
                    <div>
                        <button @click="()=>{onEditClick(0,item.id)}" class="edit-button">Add child</button>
                    </div>
                </div>
            </td>
            <td>
                
                <itemsList v-if="items.filter(i => i.parents == item.id).length>0"  :items="items" @edit-item="onEditClick" :theParent="item.id"></itemsList>
            </td>
            </tr>
    </tbody>        
</table>
</template>
<script lang="ts">

export default {
    props:['items', 'theParent'],
    data(){
          console.log("ItemsList rendered", this.items)
        return {
           itemsToRender: this.items.filter((i:any) => i.parents == this.theParent)
        }
    },
    methods: {
        divId(id){
            return `tree-item-${id}`;
        },
        onEditClick(id,parent=0) {
            this.$emit('edit-item', id,parent);
        },

        removeLines(){
            const lines=document.querySelectorAll('.connect-line');
            if(lines==null){
                return lines;
            }
            lines.forEach((line)=>{
                console.log("line",line);
                line.remove();
            });
        },
        
        async addLines(){
            this.removeLines();
            const box=gettreeBox(); 
            await this.$nextTick();                     
            if(this.theParent>0){
                const div1=document.getElementById(this.divId(this.theParent));                
                for(const c of this.itemsToRender.map(  i=>i.id )){
                    const div2=document.getElementById(this.divId(c));  
                    console.log("Add line");              
                    box.append(connectDivs(div1,div2));              
                }
            }
        }
    },
    mounted() {       
       
        this.addLines();                
    }
}
</script>
<style scoped>
.tree-table {
    border-collapse: collapse;
}
.tree-item {
    border: 1px solid #ccc;
    padding: 10px;
    margin: 5px;
    border-radius: 5px;
    background-color: #f9f9f9;
    height:200px;
}
.edit-button {    
    color: blue;
    border: none;
    

    cursor: pointer;
   
}
.item-photo {
    max-width: 100px;
    max-height: 100px;
    display: block;
    margin-bottom: 10px;
}
</style>