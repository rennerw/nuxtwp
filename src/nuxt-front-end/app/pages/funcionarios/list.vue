<style>
tr button{
    margin-right: 5px;
}

</style>

<template>
    <div>
        <Toast/>
        <ConfirmDialog></ConfirmDialog>
        <h1>Lista de Funcionários</h1>
        <br/>
        <Button @click="novo">Novo Funcionário</Button>
        <br/><br/><br/>
        
        <DataTable v-if="store.funcionarios.length > 0" :value="store.funcionarios" stripedRows>
            <Column field="id" header="ID" />
            <Column field="acf.nome" header="Nome" />
            <Column field="acf.data_nasc" header="Data Nascimento" >
                <template #body="{ data }">
                    {{ formataData(data.acf.data_nasc) }}
                </template>
            </Column>
            <Column field="acf.cpf" header="CPF" />
            <Column header="Ações">
                <template #body="{ data }">
                    <Button icon="pi pi-eye" severity="info" @click="visualizar(data.id)" />
                    <Button icon="pi pi-pencil" severity="warning" @click="editar(data.id)" />
                    <Button icon="pi pi-trash" severity="danger" @click="confirmarExclusao(data)" />
                </template>
            </Column>
        </DataTable>
        <p class="p-inputtext p-component bg-gray-100" v-else>Nenhum funcionário encontrado. Adicione um novo para ver a lista</p>
    </div>
</template>

<script setup lang="ts">

import { formataData } from '~/utils/formataData';
import { useFuncionariosStore } from '~/stores/funcionarios.store';
const store = useFuncionariosStore();
const toast = useToast();
const confirm = useConfirm();

import ConfirmDialog from 'primevue/confirmdialog';

const router = useRouter();
onMounted(async () => {
    if(store.funcionarios.length === 0) await store.listar();
    if (window.history.state?.funcionarioCriado) {
        toast.add({ severity: 'success', summary: 'Confirmado', detail: 'Funcionário criado', life: 3000 })
    }
    if (window.history.state?.funcionarioAtualizado) {
        toast.add({ severity: 'success', summary: 'Confirmado', detail: 'Funcionário atualizado', life: 3000 })
    }
    if (window.history.state?.funcionarioExcluido) {
        toast.add({ severity: 'success', summary: 'Confirmado', detail: 'Funcionário excluído', life: 3000 })
    }
    window.history.replaceState({}, document.title);
})

const novo = () => router.push(`/funcionarios/novo`);
const visualizar = (id: number) => router.push(`/funcionarios/${id}`);
const editar = (id: number) => router.push(`/funcionarios/${id}/editar`);

function confirmarExclusao(funcionario: any){
    confirm.require({
        message: 'Tem certeza que quer excluir o Funcionário '+funcionario.acf.nome+'?',
        header: 'Confirmação',
        icon: 'pi pi-exclamation-triangle',
        rejectProps: {
            label: 'Cancela',
            severity: 'secondary',
            outlined: true
        },
        acceptProps: {
            label: 'Sim, excluir',
            severity: 'danger'
        },
        accept: () => {
            excluir(funcionario.id);
        },
        reject: () => {
            
        }
    });
}

const excluir = async (id: number) => {
    await store.excluir(id).then((response: any) => {
        toast.add({ severity: 'success', summary: 'Confirmado', detail: 'Funcionário excluído', life: 3000 });

    }).catch((error: any) => {
        toast.add({ severity: 'error', summary: 'Erro', detail: 'Erro ao excluir funcionário', life: 3000 });
    });
}
</script>