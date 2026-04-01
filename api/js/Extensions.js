/**
 * Replace dinâmico
 * @param {string} stringFormatter String a ser formatada
 */
String.format = function(stringFormatter) {
    for (var i = 1; i < arguments.length; i++) {
        stringFormatter = stringFormatter.replace("{" + (i - 1) + "}", arguments[i]);
    }
    return stringFormatter;
}

/**
 * Deserializa uma string
 * @param {string} string String serializada
 */
function deserialize(string){
    var parameters = string.substring(string.indexOf("?") + 1);
    parameters = parameters.split("&");
    var i = 0;
    var obj = {};
    for (i = 0; i < parameters.length; i++) {
        var tmp = parameters[i].split("=");
        var key = decodeURIComponent(tmp[0]);
        if(key.includes("[]")){
            key = key.replace("[]","");
            if(Array.isArray(obj[key]))
                obj[key].push(tmp[1]);
            else
                obj[key] = [tmp[1]];
        }
        else
            obj[key] = decodeURIComponent(tmp[1]);
    }
    return obj;
}
/**
 * Serializa um objeto num formato de string equivalent ao formData
 * @param {{}} obj Objeto a ser serializado
 */
function serializeObject(obj){
    var serialized = "?";
    Object.keys(obj).forEach((value,index) => {
        if(Array.isArray(obj[value])){
            for(var i = 0; i < obj[value].length; i++){
                serialized += `${value}[]=${obj[value][i]}&`;
            }
        }
        else
            serialized += `${value}=${obj[value]}&`;
    });
    return serialized.slice(0, -1);
}
/**
 * 
 * @param {{
 * table: JQueryElement,
 * columns: [{title: string, data: string}],
 * content: [{}],
 * serverSide: boolean,
 * serverSideInfo: {Command: string, Filter: {}},
 * paginate: boolean,
 * ordering: boolean,
 * pageLength: number,
 * order: [number,string],
 * searching: boolean,
 * lengthChange: boolean,
 * exportable: boolean
 * }} param0 
 */
function dtTable({table, columns, content, serverSide, serverSideInfo, ordering, paginate, pageLength, order, searching, lengthChange, exportable}){
    if(ordering === undefined) ordering = true;
    if(paginate === undefined) paginate = true;
    if(serverSide === undefined) serverSide = false;
    if(pageLength === undefined) pageLength = 10;
    if(order === undefined) order = [[0,"asc"]];
    if(searching === undefined) searching = true;
    if(lengthChange === undefined) lengthChange = true;
    if(exportable === undefined) exportable = false;
    var options = {					
        responsive: true,
        paginate: paginate,
        pageLength: pageLength,
        order: order,
        searching: searching,
        lengthChange: lengthChange,
        columns: columns
    }
    if(exportable){
        options["dom"] = 'Bfrtip';
        options["buttons"] = ['excel', 'csv', 'pdf', 'print']
    }
    /**
     * 
     * @param {JQueryElement} _table 
     * @param {[{title: string, data: string}]} _columns
     * @param {[{}]} _data 
     */
    const fillTable = function(_table, _columns, _data, _options){
        var content = _data.map(row => ("<tr>"+_columns.map(column => ("<td>"+row[column.data]+"</td>")).join(" ")+"</tr>")).join(" ");
        _options["data"] = _data;
        try {
            if($.fn.DataTable.isDataTable(table)){
                table.DataTable().destroy();
                table.empty();
            }
            // table.find("tbody").html(content);
            table.DataTable(_options);
        }
        catch (err) {
            console.log(err.message);
        }
    }
    
    if(serverSide){
        options["ajax"] = String.format(API_URL, serverSideInfo.Command);
    }
    fillTable(table, columns, content, options);
}