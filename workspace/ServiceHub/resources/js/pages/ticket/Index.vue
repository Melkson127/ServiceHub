<script setup lang="ts">
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/AppLayout.vue'

type Ticket = {
  id: number
  title: string
  description: string
  project_id: number
  created_at: string
  updated_at: string
}
type Project = {
  id:number,
  name:string
}
type PaginationLink = {
  url: string | null
  label: string
  active: boolean
}

type PaginatedTickets = {
  data: Ticket[]
  links: PaginationLink[]
  last_page: number
}

const props = defineProps<{
  tickets: PaginatedTickets
  projects: Array<Project>
  project_id: number
  filters?: {
    search?: string
    project_id?:number
  }
}>()

const search = ref(props.filters?.search ?? '')
const projects = props.projects;
const projectId = props.project_id;
function fetchTickets() {
  router.get(
    '/ticket',
    { search: search.value || undefined },
    { preserveState: true, replace: true },
  )
}

function clearFilters() {
  search.value = ''
  fetchTickets()
}

function goToPage(url: string | null) {
  if (!url) return
  router.visit(url, { preserveState: true, replace: true })
}
</script>

<template>
  <AppLayout>
    <Head title="Tickets" />
    <section class="space-y-6">
      <div class="shadow-sm">
        <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
          <h1 class="text-2xl font-bold">Tickets</h1>
          <Link href="/ticket/create" class="btn btn-primary">Novo Ticket</Link>
        </div>
        <form @submit.prevent="fetchTickets" class="grid grid-cols-1 gap-3 md:grid-cols-5">
          <input v-model="search" type="text" placeholder="Pesquisar por título..." class="input input-bordered md:col-span-2" />
          
          <select v-model="projectId" class="select select-bordered">
            <option value="">Todas os Projetos</option>
            <option v-for="project in projects" :key="project.id" :value="String(project.id)">
              {{ project.name }}
            </option>
          </select>
          <div class="flex gap-2 md:justify-end">
            <button type="submit" class="btn btn-secondary flex-1 md:flex-none">Buscar</button>
            <button type="button" @click="clearFilters" class="btn btn-ghost">Limpar</button>
          </div>
        </form>
      </div>
      <div v-if="props.tickets.data.length" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
        <article v-for="ticket in props.tickets.data" :key="ticket.id" class="flex min-h-40 flex-col rounded-xl border border-gray-200 bg-white p-6 shadow-sm cursor-pointer hover:bg-gray-50 transition" @click="$router.visit(`/ticket/${ticket.id}/edit`)">
          <div class="mb-3 flex items-start justify-between gap-2">
            <h2 class="text-lg font-semibold text-gray-900">{{ ticket.title }}</h2>
            <span class="rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-500">#{{ ticket.id }}</span>
          </div>
          <p class="mb-4 text-sm text-gray-600">{{ ticket.description }}</p>
        </article>
      </div>
      <div v-else class="text-gray-500">Nenhum ticket encontrado.</div>
      <div v-if="props.tickets.last_page > 1" class="flex justify-center">
        <nav class="inline-flex -space-x-px">
          <button v-for="(link, i) in props.tickets.links" :key="i" :disabled="!link.url" @click="goToPage(link.url)" :class="['border border-gray-300 px-3 py-1', link.active ? 'bg-blue-500 text-white' : 'bg-white text-gray-700', !link.url ? 'pointer-events-none opacity-50' : 'cursor-pointer']" v-html="link.label" />
        </nav>
      </div>
    </section>
  </AppLayout>
</template>
