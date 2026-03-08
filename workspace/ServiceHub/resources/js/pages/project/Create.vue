<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3'
import InputError from '@/components/InputError.vue'
import AppLayout from '@/layouts/AppLayout.vue'
import { Button } from '@/components/ui/button'
import { Input } from '@/components/ui/input'
import { Label } from '@/components/ui/label'
import type { BreadcrumbItem } from '@/types'

type CompanyOption = {
  id: number
  name: string
}

const props = defineProps<{
  companies: CompanyOption[]
}>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Projetos', href: '/project' },
  { title: 'Novo Projeto', href: '/project/create' },
]

const form = useForm({
  name: '',
  description: '',
  initial_date: '',
  finish_date: '',
  company_id: '',
})

function submit() {
  form.post('/project', {
    preserveScroll: true,
    onSuccess: () => form.reset(),
  })
}
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Novo Projeto" />

    <section class="mx-auto w-full max-w-4xl py-6">
      <div class="mb-6">
        <h1 class="text-3xl font-semibold tracking-tight">Cadastrar projeto</h1>
        <p class="mt-1 text-sm text-muted-foreground">
          Informe os dados do projeto e vincule a uma companhia.
        </p>
      </div>

      <div class="rounded-xl border bg-card shadow-sm">
        <div class="border-b px-6 py-4">
          <h2 class="text-base font-medium">Dados do projeto</h2>
        </div>

        <form @submit.prevent="submit" class="space-y-6 px-6 py-5">
          <div class="space-y-2">
            <Label for="name">Nome do projeto</Label>
            <Input
              id="name"
              v-model="form.name"
              type="text"
              name="name"
              placeholder="Ex.: Implantação CRM"
              required
            />
            <InputError :message="form.errors.name" />
          </div>

          <div class="space-y-2">
            <Label for="description">Descrição</Label>
            <textarea
              id="description"
              v-model="form.description"
              name="description"
              rows="4"
              class="textarea textarea-bordered w-full"
              placeholder="Resumo do objetivo e escopo do projeto..."
              required
            />
            <InputError :message="form.errors.description" />
          </div>

          <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
              <Label for="initial_date">Data de início</Label>
              <Input id="initial_date" v-model="form.initial_date" type="date" name="initial_date" required />
              <InputError :message="form.errors.initial_date" />
            </div>

            <div class="space-y-2">
              <Label for="finish_date">Data de término</Label>
              <Input id="finish_date" v-model="form.finish_date" type="date" name="finish_date" required />
              <InputError :message="form.errors.finish_date" />
            </div>
          </div>

          <div class="space-y-2">
            <Label for="company_id">Companhia</Label>
            <select id="company_id" v-model="form.company_id" name="company_id" class="select select-bordered w-full" required>
              <option disabled value="">Selecione uma companhia</option>
              <option v-for="company in props.companies" :key="company.id" :value="company.id">
                {{ company.name }}
              </option>
            </select>
            <InputError :message="form.errors.company_id" />
          </div>

          <div class="flex flex-col-reverse gap-2 border-t pt-5 sm:flex-row sm:justify-end">
            <Link href="/project" class="inline-flex">
              <Button type="button" variant="outline" class="w-full sm:w-auto">Cancelar</Button>
            </Link>
            <Button type="submit" :disabled="form.processing" class="w-full sm:w-auto">
              {{ form.processing ? 'Salvando...' : 'Salvar projeto' }}
            </Button>
          </div>
        </form>
      </div>
    </section>
  </AppLayout>
</template>
