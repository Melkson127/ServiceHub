<script setup lang="ts">
import { computed, ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

type CompanyOption = {
  id: number
  name: string
}

type Project = {
  id: number
  name: string
  description: string
  initial_date: string
  finish_date: string
  company: CompanyOption | null
}

type PaginationLink = {
  url: string | null
  label: string
  active: boolean
}

type PaginatedProjects = {
  data: Project[]
  links: PaginationLink[]
  last_page: number
}

const props = defineProps<{
  projects: PaginatedProjects
  companies: CompanyOption[]
  filters?: {
    search?: string
    company_id?: string | number
  }
}>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Projetos', href: '/project' },
]

const search = ref(props.filters?.search ?? '')
const companyId = ref(props.filters?.company_id ? String(props.filters.company_id) : '')
const sortBy = ref<'latest' | 'name'>('latest')

const visibleProjects = computed(() => {
  const items = [...props.projects.data]

  if (sortBy.value === 'name') {
    items.sort((a, b) => a.name.localeCompare(b.name))
  }

  return items
})

function fetchProjects() {
  router.get(
    '/project',
    {
      search: search.value || undefined,
      company_id: companyId.value || undefined,
    },
    { preserveState: true, replace: true },
  )
}

function clearFilters() {
  search.value = ''
  companyId.value = ''
  sortBy.value = 'latest'
  fetchProjects()
}

function goToPage(url: string | null) {
  if (!url) return

  router.visit(url, {
    preserveState: true,
    replace: true,
  })
}

function formatDate(date: string) {
  return new Intl.DateTimeFormat('pt-BR').format(new Date(date))
}
</script>

<template>
  <AppLayout :breadcrumbs="breadcrumbs">
    <Head title="Projetos" />

    <section class="space-y-6">
      <div class="shadow-sm">
        <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
          <h1 class="text-2xl font-bold">Projetos</h1>
          <Link href="/project/create" class="btn btn-primary">Novo Projeto</Link>
        </div>

        <form @submit.prevent="fetchProjects" class="grid grid-cols-1 gap-3 md:grid-cols-5">
          <input
            v-model="search"
            type="text"
            placeholder="Pesquisar por nome..."
            class="input input-bordered md:col-span-2"
          />

          <select v-model="companyId" class="select select-bordered">
            <option value="">Todas as companhias</option>
            <option v-for="company in props.companies" :key="company.id" :value="String(company.id)">
              {{ company.name }}
            </option>
          </select>

          <select v-model="sortBy" class="select select-bordered">
            <option value="latest">Mais recentes</option>
            <option value="name">Nome (A-Z)</option>
          </select>

          <div class="flex gap-2 md:justify-end">
            <button type="submit" class="btn btn-secondary flex-1 md:flex-none">Buscar</button>
            <button type="button" @click="clearFilters" class="btn btn-ghost">Limpar</button>
          </div>
        </form>
      </div>

      <div v-if="visibleProjects.length" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article
          v-for="project in visibleProjects"
          :key="project.id"
          class="flex min-h-56 flex-col rounded-xl border border-gray-200 bg-white p-6 shadow-sm"
        >
          <div class="mb-3 flex items-start justify-between gap-2">
            <h2 class="text-lg font-semibold text-gray-900">{{ project.name }}</h2>
            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-500">
              #{{ project.id }}
            </span>
          </div>

          <p class="mb-4 text-sm text-gray-600">{{ project.description }}</p>

          <div class="mt-auto space-y-1 text-xs text-gray-500">
            <p><span class="font-medium text-gray-700">Companhia:</span> {{ project.company?.name || '-' }}</p>
            <p><span class="font-medium text-gray-700">Início:</span> {{ formatDate(project.initial_date) }}</p>
            <p><span class="font-medium text-gray-700">Fim:</span> {{ formatDate(project.finish_date) }}</p>
          </div>
        </article>
      </div>

      <div v-else class="text-gray-500">Nenhum projeto encontrado.</div>

      <div v-if="props.projects.last_page > 1" class="flex justify-center">
        <nav class="inline-flex -space-x-px">
          <button
            v-for="(link, i) in props.projects.links"
            :key="i"
            :disabled="!link.url"
            @click="goToPage(link.url)"
            :class="[
              'border border-gray-300 px-3 py-1',
              link.active ? 'bg-blue-500 text-white' : 'bg-white text-gray-700',
              !link.url ? 'pointer-events-none opacity-50' : 'cursor-pointer',
            ]"
            v-html="link.label"
          />
        </nav>
      </div>
    </section>
  </AppLayout>
</template>
