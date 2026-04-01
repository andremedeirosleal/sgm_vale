/**
 * Inicializa a autenticação com a intranet da Vale
 */
class Authentication{
    /**
     * Realiza a autenticação com a intranet da Vale
     * @param {string} user Usuário Vale
     * @param {string} password Senha Vale
     * @param {string} url URL da API
     * @param {function} callback Função executada após a resposta da autenticação
     */
    constructor(user, password, url, callback){
        this.User = user;
        this.Password = password;
        this.Url = url;
        this.Callback = callback;
    }
    /**
     * Envia os dados para o servidor e executa uma ação após finalizar a requisição
     * @returns {void}
     */
    winAuthenticate(){

        var url = this.Url;
        var User = this.User;
        var Password = this.Password;

        var data = serializeObject({User, Password});
        data = data.substring(1);

        var xhr = new XMLHttpRequest();
        xhr.responseType = "json";
        xhr.onreadystatechange = () =>{
            if(xhr.readyState == 4 && xhr.status == 200){
                if(typeof this.Callback == "function"){
                    if(xhr.response != null){
                        session = new Session();
                        session.HasSession = true;
                        session.SessionInfo = xhr.response;
                        this.Callback(xhr.response);
                    }
                }
            }
        }
        xhr.open('POST', url, true, User, Password);
        xhr.setRequestHeader("Access-Control-Allow-Origin","*");
        xhr.setRequestHeader("Content-Type","application/x-www-form-urlencoded;");
        xhr.withCredentials = true;
        xhr.send(data);
    }
}