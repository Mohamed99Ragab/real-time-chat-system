<script setup>
import { ref, onMounted, nextTick } from 'vue';

const messages = ref([]);
const newMessage = ref('');
const file = ref(null);
const sending = ref(false);
const bottom = ref(null);
const user = ref(null); // inject from Blade

// get auth user onMounted form api
const fetchAuth = async () => {
  const { data } = await axios.get('/user', { withCredentials: true });
  user.value = data;
};

const fetchMessages = async () => {
  const { data } = await axios.get('/messages', { withCredentials: true });
  messages.value = data;
  await nextTick(); bottom.value?.scrollIntoView({ behavior: 'auto' });
};

const onFileChange = (e) => { file.value = e.target.files[0] ?? null; };

const sendMessage = async () => {
  if (!newMessage.value && !file.value) return;

  sending.value = true;
  try {
    const form = new FormData();
    if (newMessage.value) form.append('body', newMessage.value);
    if (file.value) form.append('file', file.value);

    const { data } = await axios.post('/messages', form, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
    messages.value.push(data);
    newMessage.value = '';
    file.value = null;
    document.getElementById('file-input').value = '';
    await nextTick(); bottom.value?.scrollIntoView({ behavior: 'smooth' });
  } finally {
    sending.value = false;
  }
};

onMounted(async () => {
  await fetchMessages();
  await fetchAuth();

  window.Echo.private('public-chat')
    .listen('.message.sent', (e) => {
      // Avoid duplicates: server broadcasts to others; this receives peer messages
      messages.value.push(e.message ?? e); // depending on payload structure
      nextTick().then(() => bottom.value?.scrollIntoView({ behavior: 'smooth' }));
    });
});
</script>

<template>
  <div class="min-h-screen flex flex-col">
   

    <main class="flex-1 max-w-4xl w-full mx-auto p-4">
      <div class="border rounded-xl h-[70vh] flex flex-col">
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
          <div v-for="m in messages" :key="m.id" class="flex"
               :class="m.user_id === user?.id ? 'justify-end' : 'justify-start'">
            <div class="max-w-[70%] rounded-2xl px-4 py-2 shadow"
                 :class="m.user_id === user?.id ? 'bg-blue-100' : 'bg-gray-100'">
              <div class="text-xs text-gray-500 mb-1">
                {{ m.user?.name }} • {{ new Date(m.created_at).toLocaleTimeString() }}
              </div>
              <div v-if="m.body" class="whitespace-pre-wrap">{{ m.body }}</div>
              <div v-if="m.file_url" class="mt-2">
                <a class="text-blue-600 underline break-all" :href="m.file_url" target="_blank" rel="noopener">
                  📎 {{ m.file_name ?? 'download file' }}
                </a>
                <div class="text-xs text-gray-500">
                  {{ m.file_mime }} • {{ (m.file_size/1024).toFixed(1) }} KB
                </div>
              </div>
            </div>
          </div>
          <div ref="bottom"></div>
        </div>

        <form @submit.prevent="sendMessage" class="p-3 border-t flex gap-2">
          <input
            v-model="newMessage"
            type="text"
            placeholder="Type a message..."
            class="flex-1 border rounded-xl px-3 py-2 focus:outline-none focus:ring w-full"
          />
          <input id="file-input" type="file" @change="onFileChange" class="hidden" />
          <label for="file-input" class="cursor-pointer px-3 py-2 border rounded-xl bg-gray-50">📎</label>
          <button :disabled="sending" class="px-4 py-2 rounded-xl text-white"
                  :class="sending ? 'bg-blue-300' : 'bg-blue-600 hover:bg-blue-700'">
            Send
          </button>
        </form>
      </div>
    </main>
  </div>
</template>

<style scoped>
/* minimal extras if needed */
</style>
