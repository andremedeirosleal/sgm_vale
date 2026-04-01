const domains = ["cvrd.br","valenet.valeglobal.net","intranet.valepub.net","tovm.vale.br"];
const api_url = "http://br2250046/api_credencial_.asp";
const authType = "ldap";

class Authentication{
    constructor(user, password, callback){
        this.User = user;
        this.Password = password;
        this.Callback = callback;
        this.Url_Api = "http://br2250046/api_credencial_.asp";
    }
    get Url(){
        return this.Url_Api;
    }
    set Url(url){
        this.Url_Api = url;
    }
    auth_api(){
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = () =>{
            if(xhr.readyState == 4 && xhr.status == 200){
                if(typeof this.Callback == "function")
                    this.Callback(xhr.responseText);
            }
        }
        var url = this.Url + `?inputlogin=${this.User}&inputsenha=${this.Password}`;
        xhr.open('get',url);
        xhr.send();
    }
}
const auth_api = (user, password, callback)=>{
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = () =>{
        if(xhr.readyState == 4 && xhr.status == 200){
            if(typeof callback == "function")
                callback(xhr.responseText);
        }
    }
    var url = api_url + `?inputlogin=${user}&inputsenha=${password}`;
    xhr.open('get',url);
    xhr.send();
}

const auth = (user, password) =>{
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = () =>{
        // console.log(xhr.responseText);
        if(xhr.readyState == 4 && xhr.status == 200){
            console.log(xhr.responseText);
        }
    }
    // var url = `${authType}://${user}:${password}@${domains[2]}`; /** Web Authentication */
    var host = domains[3].split(".");
    var hostname = "";
    host.forEach((value, index)=>{
        hostname += `DC=${value},`;
    });
    hostname = hostname.slice(0,-1);
    var url = `${authType}://${hostname},cn=${user}`;
    console.log(url);
    xhr.open('get',url);
    xhr.send();
}