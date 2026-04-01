class Session{
    /**
     * 
     * @param {function} callback Função a ser executada após o inicio da sessão
     */
    constructor(callback){
        this.HasSession = false;
        /**
         * @type {{}} Session_Info
         */
        this.Session_Info = {};
        this.Callback = callback;
    }
    COMMANDS = {
        "getSession": "getSession",
        "checkSession": "checkSession",
        "endSession": "logout"
    }
    get SessionInfo(){
        return this.Session_Info;
    }
    set SessionInfo(info){
        this.Session_Info = info;
    }
    /**
     * Obtém os dados da ação no servidor
     * @returns {void} void
     */
    Start(){
        var url = String.format(API_URL, this.COMMANDS.getSession);
        var xhr = new XMLHttpRequest();
        xhr.responseType = "json";
        xhr.onreadystatechange = () =>{
            if(xhr.readyState == 4 && xhr.status == 200){
                if(xhr.response != null && (xhr.response.length > 0 || !Array.isArray(xhr.response)) ){
                    this.HasSession = true;
                    this.SessionInfo = xhr.response;
                    if(typeof this.Callback == "function"){
                        this.Callback(xhr.response);
                    }
                }
            }
        }
        xhr.open('GET', url, true);
        xhr.setRequestHeader("Access-Control-Allow-Origin","*");
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded;");
        xhr.withCredentials = true;
        xhr.send();
    }
    /**
     * Encerra a sesão com o servidor
     * @returns {void} void
     */
    EndSession(){
        var url = String.format(API_URL, this.COMMANDS.endSession);
        var xhr = new XMLHttpRequest();
        xhr.responseType = "json";
        xhr.onreadystatechange = () =>{
            if(xhr.readyState == 4 && xhr.status == 200){
                if(xhr.response != null){
                    this.HasSession = false;
                    this.SessionInfo = {};
                    if(typeof this.Callback == "function"){
                        this.Callback(xhr.response);
                    }
                }
            }
        }
        xhr.open('GET', url, true);
        xhr.setRequestHeader("Access-Control-Allow-Origin","*");
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded;");
        xhr.withCredentials = true;
        xhr.send();
    }
}
var session = null;