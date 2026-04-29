export default class FuncionariosService {

    URL: string = "http://localhost:8081/wp-json/wp/v2/funcionarios";

    async listFuncionarios() {
        try {
            const data = await $fetch(`${this.URL}`, {
                method: 'GET'
            });
            return data;
        }
        catch (e) {
            throw e;
        }
    }

    async criarFuncionario(funcionario: any) {
        try {
            const data = await $fetch(`${this.URL}`, {
                method: 'POST',
                body: {
                    title: funcionario.nome,
                    status: 'publish',
                    acf: {
                        nome: funcionario.nome,
                        email: funcionario.email,
                        senha: funcionario.senha,
                        cpf: funcionario.cpf,
                        data_nasc: funcionario.data_nasc,
                        img: funcionario.img
                    }
                }
            })
            return data;
        }
        catch (e) {
            throw e;
        }
    }

    async atualizarFuncionario(funcionario: any) {
        try {
            const data = await $fetch(`${this.URL}/${funcionario.id}`, {
                method: 'PUT',
                body: {
                    title: funcionario.nome,
                    status: 'publish',
                    acf: {
                        nome: funcionario.nome,
                        email: funcionario.email,
                        senha: funcionario.senha,
                        cpf: funcionario.cpf,
                        data_nasc: funcionario.data_nasc,
                        img: funcionario.img
                    }
                }
            });
            console.log(data);
            return data;
        }
        catch (e) {
            throw e;
        }

    }

    async excluirFuncionario(id: number) {
        try {
            return await $fetch(`${this.URL}/${id}?force=true`, {
                method: 'DELETE'
            });
        }
        catch (e) {
            throw e;
        }
    }



}