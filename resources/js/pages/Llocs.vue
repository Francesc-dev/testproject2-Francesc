<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';
import { create_lloc, search_lloc } from '@/routes';
import { categories } from '@vueuse/core/metadata.cjs';
import { ref } from 'vue';

const props = defineProps({
    canRegister: Boolean,
    llocs: Object,
    user: Object,
});

const llocs = ref(props.llocs);

const name = ref();
const categoria = ref();
const ciutat = ref();
const descripcio = ref();
const valoracio = ref();

function createLloc(event) {
    console.log(event);
    console.dir(document.getElementById('formLlocs'));
    event.preventDefault();

    if (name.value && categoria.value && ciutat.value && descripcio.value && valoracio.value) {
        router.post(create_lloc(), {
            name: name.value,
            categoria: categoria.value,
            ciutat: ciutat.value,
            descripcio: descripcio.value,
            valoracio: valoracio.value,
        });
    };
};

async function search(event) {
    const res = await fetch(
        `/llocs/${encodeURIComponent(event.target.value)}`,
    );

    const value = await res.json();

    console.log(value.llocs);

    if (value) {
        llocs.value = value.llocs;
    }
}

</script>

<template>
    <body class="w-full">
        <nav class="h-20 bg-amber-800 flex items-center justify-between gap-4">
            <div>
                <h1 class="pl-6 h-full text-2xl text-white">MyReco</h1>
            </div>
            <div>
                <Link
                    v-if="$page.props.auth.user"
                    :href="dashboard()"
                    class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                >
                    Dashboard
                </Link>
                <template v-else>
                    <Link
                        :href="login()"
                        class="inline-block rounded-sm border border-transparent px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#19140035] dark:text-[#EDEDEC] dark:hover:border-[#3E3E3A]"
                    >
                        Log in
                    </Link>
                    <Link
                        v-if="canRegister"
                        :href="register()"
                        class="inline-block rounded-sm border border-[#19140035] px-5 py-1.5 text-sm leading-normal text-[#1b1b18] hover:border-[#1915014a] dark:border-[#3E3E3A] dark:text-[#EDEDEC] dark:hover:border-[#62605b]"
                    >
                        Register
                    </Link>
                </template>
            </div>
        </nav>
        <div class="bg-white h-fit text-black flex flex-col items-center py-10 gap-5">
            <div class="w-fit h-fit border flex flex-col text-center p-10">
                <h3 class="text-2xl pb-5">Formulari</h3>
                <form id="formLlocs" action="" method="post" class="flex flex-col items-center">
                    <div class="flex justify-between w-full gap-5">
                        <label class="text-left" for="nom">Nom: </label>
                        <input type="text" id="nom" name="nom" class="border rounded px-2" v-model="name">
                    </div>
                    <div class="flex justify-between w-full gap-5">
                        <label class="text-left" for="categoria">Categoria: </label> 
                        <select name="categoria" id="categoria" class="border rounded px-2" v-model="categoria">
                            <option value="restaurant">Restaurant</option>
                            <option value="cafeteria">Cafeteria</option>
                            <option value="parc">Parc</option>
                            <option value="museu">Museu</option>
                            <option value="platja">Platja</option>
                            <option value="altres">Altres</option>
                        </select>
                    </div>
                    <div class="flex justify-between w-full gap-5">
                        <label class="text-left" for="ciutat">Ciutat: </label>
                        <input type="text" id="ciutat" name="ciutat" class="border rounded px-2" v-model="ciutat">
                    </div>
                    <div class="flex justify-between w-full gap-5">
                        <label class="text-left" for="descripcio">Descripcio Curta: </label>
                        <input type="text" id="descripcio" name="descripcio" class="border rounded px-2" v-model="descripcio">
                    </div>
                    <div class="flex flex-col py-4">
                        <h4 class="text-xl pb-2">Valoració</h4>
                        <select name="valoracio" id="valoracio" class="border rounded px-2" v-model="valoracio">
                            <option value="0">0 Estrellas</option>
                            <option value="1">1 Estrella</option>
                            <option value="2">2 Estrellas</option>
                            <option value="3">3 Estrellas</option>
                            <option value="4">4 Estrellas</option>
                            <option value="5">5 Estrellas</option>
                        </select>
                    </div>
                    <input v-on:click="createLloc($event)" type="submit" value="Enviar" class="px-2 py-1 cursor-pointer border rounded w-fit">
                </form>
            </div>
            <div class="flex flex-col gap-5">
                <h3 class="text-center text-2xl">Llocs</h3>
                <select v-on:change="search($event)" name="filtro" id="filtro" class="border rounded px-2">
                    <option value="0">Default</option>
                    <option value="Restaurant">Restaurant</option>
                    <option value="Cafeteria">Cafeteria</option>
                    <option value="Parc">Parc</option>
                    <option value="Museu">Museu</option>
                    <option value="Platja">Platja</option>
                    <option value="Altres">Altres</option>
                </select>
                <div v-for="lloc in llocs" class="border">
                    <p>Lloc numero: {{ lloc.id }}</p>
                    <p>Nom: {{ lloc.name }}</p>
                    <p>Categoria: {{ lloc.categoria }}</p>
                    <p>Ciutat: {{ lloc.ciutat }}</p>
                    <p>Descripcio: {{ lloc.descripcio }}</p>
                    <p>Valoracio: {{ lloc.valoracio }}</p>
                    <p>Data: {{ lloc.created_at }}</p>
                </div>
            </div>
        </div>
    </body>
</template>