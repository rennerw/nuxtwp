<style>
label{
    cursor: pointer;
}
</style>
<template>
    <h1>Detalhes funcionário</h1>
    <Toast/>
    <ConfirmDialog></ConfirmDialog>
    <div class="bg-white text-black p-6 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-10 gap-4">

        <div class="md:col-span-6 grid grid-cols-1 md:grid-cols-2 gap-4 content-start">
    
          <div>
            <label>Nome</label>
            <p class="p-inputtext p-component bg-gray-100">{{ funcionario?.acf.nome ?? '' }}</p>
          </div>
    
          <div>
            <label>Email
            <p class="p-inputtext p-component bg-gray-100">{{ funcionario?.acf.email ?? '' }}</p>
            </label>
          </div>
    
          <div>
            <label>CPF
            <p class="p-inputtext p-component bg-gray-100">{{ funcionario?.acf.cpf ?? '' }}</p>
            </label>
          </div>
    
          <div>
            <label>Data de Nascimento
            <p class="p-inputtext p-component bg-gray-100">{{ formataData( funcionario?.acf.data_nasc ?? '' ) }}</p>
            </label>
          </div>
    
        </div>
    
        <!-- lado direito: 40% ocupando toda a altura -->
        <div class="md:col-span-4 flex flex-col items-center gap-4">
            <label>Imagem
            <img :src="funcionario?.acf.img ?? 'https://http.cat/404.jpg'" alt="Image" class="shadow-md rounded-xl w-full sm:w-64 mt-4" />
            </label>
        </div>
    </div>
    <div class="w-100 pt-4 flex justify-center flex-row gap-4">
        <Button type="button" severity="secondary" label="Voltar" @click="voltarLista()" class="d-block"/>
        <Button type="button" severity="warning" label="Editar" @click="editar(ID)" class="d-block"/>
        <Button type="button" severity="danger" label="Excluir" @click="confirmarExclusao()" class="d-block"/>
    </div>
</div>
</template>

<script setup lang="ts">

import { formataData } from '~/utils/formataData';
const router = useRouter();
const confirm = useConfirm();
const toast = useToast();
const ID = Number(useRoute().params.id);

import { useFuncionariosStore } from '~/stores/funcionarios.store';
const store = useFuncionariosStore();
const funcionario = await store.selecionarFuncionario(ID);

function voltarLista(success = false) {
    if(success) router.push({path: '/funcionarios/list', state: { funcionarioExcluido: true }});
    else router.push('/funcionarios/list');
}

function editar(id: number) {
    router.push(`/funcionarios/${id}/editar`);
}

function confirmarExclusao(){
    confirm.require({
        message: 'Tem certeza que quer excluir?',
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
            excluir(ID);
        },
        reject: () => {
            
        }
    });
}

async function excluir(id: number) {
    await store.excluir(id).then((response: any) => {
        toast.add({ severity: 'success', summary: 'Confirmado', detail: 'Funcionário excluído', life: 3000 });
        voltarLista(true);
    }).catch((error: any) => {
        toast.add({ severity: 'error', summary: 'Erro', detail: 'Erro ao excluir funcionário', life: 3000 });
    });
}

</script>