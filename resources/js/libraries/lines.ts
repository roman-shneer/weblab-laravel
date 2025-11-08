export function connectDivs(div1:HTMLElement, div2:HTMLElement, className = '') { // draw a line connecting elements
    const thickness = 2;
    const off1 = getOffset(div1);
    const off2 = getOffset(div2);

    // bottom right
    const x1 = off1.left + off1.width;
    const y1 = off1.top + (off1.height / 2);
    // top right
    const x2 = off2.left;
    const y2 = off2.top + (off2.height / 2);

    // distance
    const length = Math.sqrt(((x2 - x1) * (x2 - x1)) + ((y2 - y1) * (y2 - y1)));
    // center
    const cx = ((x1 + x2) / 2) - (length / 2);
    const cy = ((y1 + y2) / 2) - (thickness / 2);

    // angle
    const angle = Math.atan2((y1 - y2), (x1 - x2)) * (180 / Math.PI);
    // make hr            

    const element = document.createElement('div');
    element.style.cssText = `height:${thickness}px; left:${cx}px; top:${cy}px; width:${length}px; transform:rotate(${angle}deg);`;
    element.className = `connect-line line-${div1.dataset.id} line-${div2.dataset.id} ${className}`;    
    return element;
}

function getOffset(el:HTMLElement) {
    const treeBox = gettreeBox();
    var rect = el.getBoundingClientRect();
    if (!treeBox) {
        throw new Error("Tree box element not found");
    }
    var parentRect = treeBox.getBoundingClientRect();

    return {
        left: rect.left - parentRect.left + treeBox.scrollLeft,
        top: rect.top - parentRect.top,
        width: rect.width || el.offsetWidth,
        height: rect.height || el.offsetHeight
    };
}

export function gettreeBox() { 
    return document.querySelector('.tree-box');
}

export function divId(id:string){
    return `tree-item-${id}`;
}


export function removeLines() {
      const lines = document.querySelectorAll(".connect-line");
      if (lines == null) {
        return;
      }
      lines.forEach((line) => {
        line.remove();
      });
}