var debug = document.getElementById("debug");

var table = document.getElementById("fields");
var active = document.getElementById("active");
var user = 1;

active.style.height = table.offsetHeight + "px";

eventTds();

function eventTds(){
    var tds = table.getElementsByTagName("TD");

    for(var i = 0; i < tds.length; i++){
        tds[i].addEventListener('mouseover', activeCol , false);
    }
    document.getElementById("addBefore").addEventListener('mouseover', activeCol , false);
    document.getElementById("delete").addEventListener('mouseover', activeCol , false);
    document.getElementById("addAfter").addEventListener('mouseover', activeCol , false);
 
}

var elementTarget;

function activeCol(mouse){
    elementTarget = mouse;

    if(mouse.target == undefined){
        var element = elementTarget;
    }
    else {
        var element = elementTarget.target;
    }

    if(element.tagName == "TABLE"){
        //console.log(getParent(mouse.target, "TABLE"));
    }
    else {
        if(element.tagName == "BUTTON"){
            active.style.display = "inline-flex";
        }
        else{
            //var colgroup = getParent(element, "TABLE").children[0];
            var index = Array.prototype.indexOf.call(element.parentNode.children, element);
            //var col = "";
            var left = 0;
            for(var i = 0; i < index; i++){
                //col += "<col>";
                left++;
            }
            left = left * element.offsetWidth + table.offsetLeft;// + table.clientLeft;
            //colgroup.innerHTML = col + '<col span="1" class="active">';
            
            active.style.width = element.offsetWidth + "px";
            active.style.left = left + "px";
            active.dataset.target = index;
            active.style.display = "inline-flex";
        }
    }

    //debug.innerHTML = element.tagName;

}


function reloadActiveCol(elementStyle) {
    var aux = elementStyle;
    aux.display = "none";
    activeCol(document.elementFromPoint(elementTarget.clientX, elementTarget.clientY));
    aux.display = "block";
}

function addBeforeCol() {
    var trs = table.getElementsByTagName("TR");

    var target = active.dataset.target;
    var tr = document.createElement("TH");
    var input = document.createElement("INPUT");
    input.type = "text";
    input.name = "user"+user;
    tr.appendChild(input);
    var td = [];

    trs[0].children[target].parentElement.insertBefore(tr, trs[0].children[target]);
    for(var i = 1; i < trs.length; i++){
        td[i-1] = document.createElement("TD");

        trs[i].children[target].parentElement.insertBefore(td[i-1], trs[i].children[target]);
    }
    eventTds();
    reloadActiveCol(document.activeElement.style);
    user++;
}

function addAfterCol() {
    var trs = table.getElementsByTagName("TR");

    var target = active.dataset.target;
    var tr = document.createElement("TH");
    var input = document.createElement("INPUT");
    input.type = "text";
    input.name = "user"+user;
    tr.appendChild(input);
    var td = [];

    trs[0].children[target].parentElement.insertBefore(tr, trs[0].children[target].nextSibling);
    for(var i = 1; i < trs.length; i++){
        td[i-1] = document.createElement("TD");
        trs[i].children[target].parentElement.insertBefore(td[i-1], trs[i].children[target].nextSibling);
    }
    eventTds();
    reloadActiveCol(document.activeElement.style);
    user++;
}

function deleteCol() {
    var trs = table.getElementsByTagName("TR");

    var target = active.dataset.target;
    for(var i = 0; i < trs.length;i++){
        trs[i].children[target].remove();
    }
    reloadActiveCol(document.activeElement.style);
}

function createTable(){
    var form = document.getElementById("table");
    debug.innerHTML = $("#"+form.id).serialize();
    $.ajax({
        type: 'POST',
        url: 'createTable.php',
        data: $("#"+form.id).serialize(),
        success: function(data) {
            debug.innerHTML += data + "<br>";
        }, error: function(jqXHR, textStatus, errorThrown){
            alert(textStatus, errorThrown);
        }
    })
}

function getParent(element, tagName){
    var i = false;
    var parent = element;
    while(!i){
        parent = parent.parentElement;
        if(parent.tagName == tagName || parent.tagName == "BODY"){
            i = true;
            if(parent.tagName == "BODY"){
                //console.log("Não há parentesco");
                return null;
            }
        }
    }
    return parent;
}