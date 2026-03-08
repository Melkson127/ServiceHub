<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import InputError from '@/components/InputError.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import type { BreadcrumbItem } from '@/types'

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Tickets',
    href: '/ticket',
  },
  {
    title: 'Novo Ticket',
    href: '/ticket/create',
  },
]


const props = defineProps({
  projects: {
    type: Array,
    default: () => [],
  },
  projectId: {
    type: [String, Number],
    default: '',
  },
})
const form = useForm({
  title: '',
  description: '',
  project_id: props.projectId || '',
  detail_description: '',
  environment: '',
  system_version: '',
  attachments: null,
})

function submit() {
  const data = new FormData();
  Object.entries(form.data()).forEach(([key, value]) => {
    if (value !== null && value !== undefined) {
      data.append(key, value);
    }
  });
  if (form.attachments instanceof File) {
    data.set('attachments', form.attachments);
  }
  form.post('/ticket', {
    preserveScroll: true,
    onSuccess: () => form.reset(),
    forceFormData: true,
    data  
  });
}     
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Novo Ticket" />

    <section class="mx-auto w-full max-w-4xl py-6">
      <div class="mb-6">
        <h1 class="text-3xl font-semibold tracking-tight">Cadastrar ticket</h1>
        <p class="mt-1 text-sm text-muted-foreground">
          Preencha os dados principais para criar um novo ticket.
        </p>
      </div>

      <div class="rounded-xl border bg-card shadow-sm">
        <div class="border-b px-6 py-4">
          <h2 class="text-base font-medium">Dados do ticket</h2>
        </div>

        <form @submit.prevent="submit" class="space-y-6 px-6 py-5">
          <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
              <Label for="title">Título</Label>
              <Input
                id="title"
                v-model="form.title"
                type="text"
                name="title"
                placeholder="Ex.: Erro ao acessar página"
                required
              />
              <InputError :message="form.errors.title" />
            </div>

            <div class="space-y-2">
              <Label for="project_id">Projeto</Label>
              <template v-if="!props.projectId">
                <select
                  id="project_id"
                  v-model="form.project_id"
                  name="project_id"
                  required
                  class="input input-bordered w-full"
                >
                  <option value="" disabled>Selecione um projeto</option>
                  <option v-for="project in props.projects" :key="project.id" :value="project.id">
                    {{ project.name }}
                  </option>
                </select>
              </template>
              <template v-else>
                <Input
                  id="project_id"
                  v-model="form.project_id"
                  type="hidden"
                  name="project_id"
                />
                <div class="text-sm text-muted-foreground">
                  Projeto selecionado: {{ props.projects.find(p => p.id == props.projectId)?.name || props.projectId }}
                </div>
              </template>
              <InputError :message="form.errors.project_id" />
            </div>
          </div>

          <div class="space-y-2">
            <Label for="description">Descrição</Label>
            <Input
              id="description"
              v-model="form.description"
              type="text"
              name="description"
              placeholder="Descreva o problema ou solicitação"
              required
            />
            <InputError :message="form.errors.description" />
          </div>
           <div class="space-y-2">
            <Label for="detail_description">Descrição detalhada</Label>
            <Input
              id="detail_description"
              v-model="form.detail_description"
              type="text"
              name="detail_description"
              placeholder="Descrição detalhada do ticket (opcional)"
            />
            <InputError :message="form.errors.detail_description" />
          </div>

          <div class="space-y-2">
            <Label for="environment">Ambiente</Label>
            <Input
              id="environment"
              v-model="form.environment"
              type="text"
              name="environment"
              placeholder="Ex: Produção, Homologação, etc. (opcional)"
            />
            <InputError :message="form.errors.environment" />
          </div>

          <div class="space-y-2">
            <Label for="system_version">Versão do sistema</Label>
            <Input
              id="system_version"
              v-model="form.system_version"
              type="text"
              name="system_version"
              placeholder="Versão do sistema (opcional)"
            />
            <InputError :message="form.errors.system_version" />
          </div>

          <div class="space-y-2">
            <Label for="attachments">Arquivo JSON (opcional)</Label>
            <input
              id="attachments"
              type="file"
              name="attachments"
              accept="application/json"
              class="input input-bordered w-full"
              @change="e => form.attachments = e.target.files[0]"
            />
            <InputError :message="form.errors.attachments" />
          </div>
          <div class="flex flex-col-reverse gap-2 border-t pt-5 sm:flex-row sm:justify-end">
            <Link href="/ticket" class="inline-flex">
              <Button type="button" variant="outline" class="w-full sm:w-auto">Cancelar</Button>
            </Link>
            <Button type="submit" :disabled="form.processing" class="w-full sm:w-auto">
              {{ form.processing ? 'Salvando...' : 'Salvar ticket' }}
            </Button>
          </div>
        </form>
      </div>
    </section>
  </AppLayout>
</template>
