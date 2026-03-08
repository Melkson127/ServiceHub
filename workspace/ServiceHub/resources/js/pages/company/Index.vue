<script setup lang="ts">
import { computed, ref } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'
import type { BreadcrumbItem } from '@/types'

type Company = {
  id: number
  name: string
  description: string | null
}

type PaginationLink = {
  url: string | null
  label: string
  active: boolean
}

type PaginatedCompanies = {
  data: Company[]
  last_page: number
  links: PaginationLink[]
}

const props = defineProps<{
  companies: PaginatedCompanies
  filters?: {
    search?: string
  }
}>()

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Companhias',
    href: '/company',
  },
]

const search = ref(props.filters?.search ?? '')
const sortBy = ref<'latest' | 'name'>('latest')
const descriptionFilter = ref<'all' | 'with' | 'without'>('all')
const visibleCompanies = computed(() => {
  let items = [...props.companies.data]

  if (descriptionFilter.value === 'with') {
    items = items.filter((company) => !!company.description?.trim())
  }

  if (descriptionFilter.value === 'without') {
    items = items.filter((company) => !company.description?.trim())
  }

  if (sortBy.value === 'name') {
    items = items.sort((a, b) => a.name.localeCompare(b.name))
  }

  return items
})
function fetchCompanies() {
  router.get(
    route('company.index'),
    { search: search.value || undefined },
    { preserveState: true, replace: true },
  )
}

function clearSearch() {
  search.value = ''
  sortBy.value = 'latest'
  descriptionFilter.value = 'all'
  fetchCompanies()
}

function goToPage(url: string | null) {
  if (!url) return

  router.visit(url, {
    preserveState: true,
    replace: true,
  })
}
</script>

<template>
  <AppLayout title="Companhias" class="pl-4" :breadcrumbs="breadcrumbs">
    <div class="mb-6 shadow-sm">
      <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <h1 class="text-2xl font-bold">Companhias</h1>
        <Link href="/company/create" class="btn btn-primary">
          Nova Companhia
        </Link>
      </div>

      <form @submit.prevent="fetchCompanies" class="grid grid-cols-1 gap-3 md:grid-cols-5">
        <div class="md:col-span-2">
          <input
            v-model="search"
            type="text"
            placeholder="Pesquisar por nome..."
            class="input input-bordered w-full"
          />
        </div>

          <select v-model="sortBy" class="select select-bordered">
            <option value="latest">Mais recentes</option>
            <option value="name">Nome (A-Z)</option>
          </select>
        <div class="flex gap-2 md:justify-end">
          <button type="submit" class="btn btn-secondary flex-1 md:flex-none">Buscar</button>
          <button type="button" @click="clearSearch" class="btn btn-ghost">Limpar</button>
        </div>
      </form>

      <div class="mt-3 text-sm text-gray-500">
        {{ visibleCompanies.length }} companhia(s) exibida(s) nesta página
      </div>
    </div>

    <div v-if="visibleCompanies.length" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
      <div
        v-for="company in visibleCompanies"
        :key="company.id"
        class="flex min-h-44 flex-col rounded-xl border border-gray-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
      >
        <div class="mb-2 flex items-start justify-between gap-2">
          <h2 class="text-lg font-semibold text-black">{{ company.name }}</h2>
          <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-500">
            #{{ company.id }}
          </span>
        </div>
        <p class="mb-4 text-sm text-gray-600">
          {{ company.fantasy_name}}
        </p>
      </div>
    </div>
    <div v-else class="text-gray-500">Nenhuma companhia cadastrada.</div>

    <div v-if="props.companies.last_page > 1" class="mt-8 flex justify-center">
      <nav class="inline-flex -space-x-px">
        <button
          v-for="(link, i) in props.companies.links"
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
  </AppLayout>
</template>
