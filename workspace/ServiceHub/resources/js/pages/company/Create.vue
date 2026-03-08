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
    title: 'Companhias',
    href: '/company',
  },
  {
    title: 'Nova Companhia',
    href: '/company/create',
  },
]

const form = useForm({
  name: '',
  fantasy_name: '',
  document: '',
})

function submit() {
  form.post('/company', {
    preserveScroll: true,
    onSuccess: () => form.reset(),
  })
}
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Nova Companhia" />

    <section class="mx-auto w-full max-w-4xl py-6">
      <div class="mb-6">
        <h1 class="text-3xl font-semibold tracking-tight">Cadastrar companhia</h1>
        <p class="mt-1 text-sm text-muted-foreground">
          Preencha os dados principais para criar uma nova companhia.
        </p>
      </div>

      <div class="rounded-xl border bg-card shadow-sm">
        <div class="border-b px-6 py-4">
          <h2 class="text-base font-medium">Dados da companhia</h2>
        </div>

        <form @submit.prevent="submit" class="space-y-6 px-6 py-5">
          <div class="grid gap-5 md:grid-cols-2">
            <div class="space-y-2">
              <Label for="name">Razão social</Label>
              <Input
                id="name"
                v-model="form.name"
                type="text"
                name="name"
                placeholder="Ex.: Service Hub LTDA"
                required
              />
              <InputError :message="form.errors.name" />
            </div>

            <div class="space-y-2">
              <Label for="fantasy_name">Nome fantasia</Label>
              <Input
                id="fantasy_name"
                v-model="form.fantasy_name"
                type="text"
                name="fantasy_name"
                placeholder="Ex.: Service Hub"
                required
              />
              <InputError :message="form.errors.fantasy_name" />
            </div>
          </div>

          <div class="space-y-2">
            <Label for="document">Documento</Label>
            <Input
              id="document"
              v-model="form.document"
              type="text"
              name="document"
              maxlength="14"
              placeholder="CNPJ ou CPF (somente números)"
              required
            />
            <InputError :message="form.errors.document" />
          </div>

          <div class="flex flex-col-reverse gap-2 border-t pt-5 sm:flex-row sm:justify-end">
            <Link href="/company" class="inline-flex">
              <Button type="button" variant="outline" class="w-full sm:w-auto">Cancelar</Button>
            </Link>
            <Button type="submit" :disabled="form.processing" class="w-full sm:w-auto">
              {{ form.processing ? 'Salvando...' : 'Salvar companhia' }}
            </Button>
          </div>
        </form>
      </div>
    </section>
  </AppLayout>
</template>
