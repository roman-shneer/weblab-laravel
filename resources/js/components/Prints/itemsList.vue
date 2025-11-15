<script lang="ts" setup>
import itemsList from "./itemsList.vue";
import { connectDivs, gettreeBox, divId } from "../../libraries/lines";
import axiosPro from "../../libraries/axiosPro";
import settingIcon from "/storage/app/public/icons/settings.svg";
import {renderDate} from "../../libraries/myDate";
</script>
<template>
  <table border="1" className="tree-table">
    <tbody>
      <tr v-for="item in itemsToRender">
        <td>
          <div
            className="tree-item"
            :id="divId(item.id)"
            :ref="divId(item.id)"
            :data-id="item.id"
          >
            <div class="image-container">
              <img :src="item.photo" class="item-photo" :title="item.description"/>
            </div>
            <div>({{ item.id }}) {{ item.title }}</div>
            <div>
              <small>{{ item.date.split("-").reverse().join("-") }}</small>
            </div>
            <div>
              <span v-if="item.task!=null" @click="redirectToPrint(item.task_id)" class="exp-task" :title="item.task.description">
                <div>Task:[{{item.task.id}}] {{item.task.title}}</div>
                <div>{{renderDate(item.task.updated_at, true)}}</div>
              </span>
              <img
                :src="settingIcon"
                alt="Settings"
                width="16"
                height="16"
                class="settings-icon"
                @mouseover="enterActions(item.id)"
              />
              <div class="settings-dropdown" v-if="showActionsMenu == item.id">
                <button
                  @click="
                    () => {
                      onEditClick(0, item.id);
                    }
                  "
                  class="edit-button"
                >
                  add children
                </button>
                <button
                  data-id="item.id"
                  @click="
                    () => {
                      onEditClick(item.id);
                    }
                  "
                  class="edit-button"
                >
                  edit
                </button>
              </div>
            </div>
          </div>
        </td>
        <td>
          <itemsList
            v-if="items.filter((i) => i.parents == item.id).length > 0"
            :items="items"
            @edit-item="onEditClick"
            :theParent="item.id"
          ></itemsList>
        </td>
      </tr>
    </tbody>
  </table>
</template>
<script lang="ts">
const mousePositions = { x: 0, y: 0 };
let intval = null;
export default {
  props: ["items", "theParent"],
  data() {
    if(this.theParent==0){
      console.log('itemsList', this.items)
    }
    const ids=this.items.map(s=>s.id);
    return {
      itemsToRender: this.items.filter((i: any) => i.parents == this.theParent || (this.theParent==0 && ids.includes(parseInt(i.parents)) == false)),
      showActionsMenu: 0,
    };
  },
  methods: {
    redirectToPrint(printId){
      if(confirm("Go to the experiment page?")){
        axiosPro.go('/experiments',"showExperimentFor",printId);       
      }
    },
    enterActions(itemId) {
      const closeMenu = () => {
        this.showActionsMenu = 0;
        if (intval != null) {
          clearInterval(intval);
          intval = null;
        }
      };

      if (intval != null) {
        closeMenu();
      }
      this.showActionsMenu = itemId;

      intval = setInterval(() => {
        const treeItem = document.getElementById(divId(itemId));
        const actionMenu = treeItem.querySelector(".settings-dropdown");
        const rect = treeItem.getClientRects()[0];

        if (actionMenu == null) {
          closeMenu();
          return;
        }

        const rect2 = actionMenu.getClientRects()[0];
        if (
          (mousePositions.x > rect.left &&
            mousePositions.x < rect.right &&
            mousePositions.y > rect.top &&
            mousePositions.y < rect.bottom) ||
          (mousePositions.x > rect2.left &&
            mousePositions.x < rect2.right &&
            mousePositions.y > rect2.top &&
            mousePositions.y < rect2.bottom)
        ) {
          //inside
          return;
        } else {
          closeMenu();
        }
      }, 10);
    },
    onEditClick(id, parent = 0) {
      console.log("Edit click", id, parent);
      this.$emit("edit-item", id, parent);
    },


    async addLines() {
      //this.removeLines();
      const box = gettreeBox();
      await this.$nextTick();
      if (this.theParent > 0) {
        const div1 = document.getElementById(divId(this.theParent));
        for (const c of this.itemsToRender.map((i) => i.id)) {
          box.append(connectDivs(div1, document.getElementById(divId(c))));
        }
      }
    },
    registerMouseMove() {
      document.addEventListener("mousemove", (e) => {
        mousePositions.x = e.clientX;
        mousePositions.y = e.clientY;
      });
    },
  },
  mounted() {
    this.addLines();
    this.registerMouseMove();
  },
};
</script>
<style scoped>
.exp-task{
  border:solid black 1px;
  background:black;
  color:white;
  font-size:10px;
  padding:1px;
  line-height:1;
  display:inline-block;
}
.tree-table {
  border-collapse: collapse;
}
.tree-item {
  border: 1px solid #ccc;
  padding: 10px;
  margin: 5px;
  border-radius: 5px;
  background-color: #f9f9f9;
  height: 200px;
  width: 120px;
  position: relative;
  box-shadow:0px 8px 16px 0px rgba(0,0,0,0.2);
}
.edit-button {
  color: blue;
  border: none;
  cursor: pointer;
  display: block;
}
.edit-button:hover {
  text-decoration: underline;
}
.item-photo {
  max-width: 100%;
  max-height: 100%;
  display: block;
  margin: 0 auto 10px auto;
}
.settings-icon {
  float: right;
}
.settings-dropdown {
  position: absolute;
  background-color: #f1f1f1;
  box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);

  right: 10px;
  margin-top: 6px;
  z-index: 1;
  padding: 5px;
}
.image-container {
  height: 110px;
  background: white;
}
</style>
