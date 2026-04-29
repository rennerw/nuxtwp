import { defineStore } from 'pinia'
import FuncionariosService from '~/services/funcionarios/funcionarios.service'
const service = new FuncionariosService();

export const useFuncionariosStore = defineStore('funcionarios', {
    state: () => ({
        funcionarios: [] as any[],
        loading: false,
    }),

    actions: {
        async listar() {
            this.loading = true
            try {
                this.funcionarios = await service.listFuncionarios() as any;
            } catch (e: any) {
                throw e;
            } finally {
                this.loading = false
            }
        },
        async selecionarFuncionario(id: number) {
            try {
                await this.listar();
                const item = this.funcionarios.filter((item) => item.id === id)[0];
                return item;
            }
            catch (e: any) {
                throw e;
            }
        },
        async atualizar(funcionario: any) {
            this.loading = true
            try {
                await service.atualizarFuncionario(funcionario);
                await this.listar();
            } catch (e: any) {
                throw e;
            } finally {
                this.loading = false
            }
        },
        async criar(funcionario: any) {
            this.loading = true
            try {
                await service.criarFuncionario(funcionario);
                await this.listar();
            } catch (e: any) {
                throw e;
            } finally {
                this.loading = false
            }
        },
        async excluir(id: number) {
            this.loading = true
            try {
                await service.excluirFuncionario(id);
                await this.listar();
            } catch (e: any) {
                throw e;
            } finally {
                this.loading = false
            }
        },

    }
})