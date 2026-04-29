<style>
label{
    cursor: pointer;
}
</style>
<template>
    <h1>Novo funcionário</h1>
    <Toast/>
    <div v-if="Object.keys(backEndErrors).length > 0" class="mb-4 p-4 border border-red-400 rounded-lg bg-red-50">
        <div v-for="(errors, field) in backEndErrors" :key="field" class="mb-2">
            <h3 class="font-semibold capitalize">{{ field }}:</h3>
            <ul class="list-disc list-inside">
                <li v-for="(error, index) in errors" :key="index" class="text-red-600">{{ error }}</li>
            </ul>
        </div>
    </div>
    <Form v-slot="$form" :resolver @submit="onFormSubmit" class="bg-white text-black p-6 rounded-lg shadow-md">
    <div class="grid grid-cols-1 md:grid-cols-10 gap-4">

        <div class="md:col-span-6 grid grid-cols-1 md:grid-cols-2 gap-4 content-start">
    
          <div>
            <label>Nome
            <InputText name="nome" type="text" fluid/>
            <template v-if="$form.nome?.invalid">
                <Message v-for="(error, index) of $form.nome.errors" :key="index" severity="error" size="small" variant="simple">{{ error.message }}</Message>
            </template>
            </label>
          </div>
    
          <div>
            <label>Email
            <InputText name="email" type="email" fluid />
            <template v-if="$form.email?.invalid">
                <Message v-for="(error, index) of $form.email.errors" :key="index" severity="error" size="small" variant="simple">{{ error.message }}</Message>
            </template>
            </label>
          </div>
    
          <div>
            <label>Senha
            <Password name="senha" weakLabel="Muito fraca" mediumLabel="Senha mediana" strongLabel="Senha forte" fluid />
            <template v-if="$form.senha?.invalid">
                <Message v-for="(error, index) of $form.senha.errors" :key="index" severity="error" size="small" variant="simple">{{ error.message }}</Message>
            </template>
            </label>
          </div>
    
          <div>
            <label>Confirmar Senha
            <InputText name="confirmar_senha" type="password" fluid />
            
            </label>
          </div>
    
          <div>
            <label>CPF
            <InputMask name="cpf" mask="999.999.999-99" type="text" fluid />
            <template v-if="$form.cpf?.invalid">
                <Message v-for="(error, index) of $form.cpf.errors" :key="index" severity="error" size="small" variant="simple">{{ error.message }}</Message>
            </template>
            </label>
          </div>
    
          <div>
            <label>Data de Nascimento
            <InputText name="data_nasc" type="date" fluid />
            <template v-if="$form.data_nasc?.invalid">
                <Message v-for="(error, index) of $form.data_nasc.errors" :key="index" severity="error" size="small" variant="simple">{{ error.message }}</Message>
            </template>
            </label>
          </div>
    
        </div>
    
        <!-- lado direito: 40% ocupando toda a altura -->
        <div class="md:col-span-4 flex flex-col items-center gap-4">
            <label>Imagem
            <FileUpload chooseLabel="Escolher arquivo" mode="basic" @select="onFileSelect" customUpload auto severity="primary" class="p-button-outlined"/>
            <InputText name="img" type="hidden" v-model="src" class="hidden" />
            <img v-if="src" :src="src" alt="Image" class="shadow-md rounded-xl w-full sm:w-64 mt-4" />
            <Message v-if="$form.img?.invalid" severity="error" size="small" variant="simple">
                {{ $form.img.error?.message }}
            </Message>
            </label>
        </div>
    </div>
    <div class="w-100 pt-4 grid justify-items-center">
        <Button type="submit" severity="success" label="CADASTRAR" :loading="store.loading" class="content-center" />
    </div>
    </Form>
</template>

<script setup lang="ts">

import { useFuncionariosStore } from '~/stores/funcionarios.store';
const toast = useToast();
const store = useFuncionariosStore();
import { ref } from "vue";
import InputMask from 'primevue/inputmask';
import type { FileUploadSelectEvent } from 'primevue/fileupload'
import Password from 'primevue/password';
import FileUpload from 'primevue/fileupload';
import { validaCPF } from '~/utils/validaCPF';
import { zodResolver } from '@primevue/forms/resolvers/zod'
import { z } from 'zod'
import type { FormSubmitEvent } from '@primevue/forms';

const src = ref<string | null>(null);
const backEndErrors = ref<Record<string, string[]>>({})
const selectedFile = ref<File | null>(null);

const schema = z.object({
    nome: z.string({ error: 'Nome obrigatório' }).min(1, 'Nome é obrigatório').max(100, 'Nome muito grande, máximo de 100 caracteres'),
    email: z.string({ error: 'Email obrigatório' }).email('Email inválido').max(100, 'Nome muito grande, máximo de 100 caracteres'),
    senha: z.string({ error: 'Senha obrigatória' }).min(8, 'Mínimo 8 caracteres').default('Senha é obrigatória'),
    confirmar_senha: z.string({ error: 'Confirme a senha' }).min(1, 'Confirme a senha').default('Confirme a senha'),
    cpf: z.string({ error: 'CPF obrigatório' }).refine(validaCPF, { message: 'CPF inválido' }).default('CPF é obrigatório'),
    data_nasc: z.string({ error: 'Data é obrigatória' }),
    img: z.any().refine(() => selectedFile.value !== null, {
        message: 'Imagem é obrigatória'
    }),
}).refine(data => data.senha === data.confirmar_senha, {
    message: 'Senhas não conferem',
    path: ['confirmar_senha']
});



function onFileSelect(event: FileUploadSelectEvent) {
    const files = event.files;
    
    if (files && files.length > 0) {
        selectedFile.value = files[0] as File;
        const reader = new FileReader();
        reader.onload = async (e) => {
            src.value = e.target?.result as string;
        };
        
        reader.readAsDataURL(selectedFile.value);
    }
    else{
        src.value = null;
        selectedFile.value = null;
    }

}

const resolver = zodResolver(schema)

async function onFormSubmit(event: FormSubmitEvent) {
    try{
        const values = event.values;
        if (event.valid === false) {
            return;
        }

        backEndErrors.value = {};
        const uploadForm = new FormData()
        uploadForm.append('file', selectedFile.value!)
    
        const media = await $fetch(`http://localhost:8081/wp-json/wp/v2/media`, {
            method: 'POST',
            headers: { 'Content-Disposition': `attachment` },
            body: uploadForm
        }) as any;
    
        await store.criar({ ...values, img: media.source_url })
        useRouter().push({
            path: '/funcionarios/list',
            state: { funcionarioCriado: true }
        });
    }
    catch(error: any){
        backEndErrors.value = error.data?.data?.errors || {};
        toast.add({ severity: 'error', summary: 'Erro', detail: 'Erro ao criar funcionário', life: 3000 });
    }

}

</script>