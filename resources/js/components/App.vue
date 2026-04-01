<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-200 p-6">

    <!-- HEADER -->
    <h1 class="text-3xl font-bold text-center text-blue-700 mb-8">
      🚀 Post Manager
    </h1>

    <!-- CREATE / EDIT CARD -->
    <div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-md mb-8">
      <h2 class="text-xl font-semibold mb-4">
        ✍️ {{ editMode ? 'Edit Post' : 'Create Post' }}
      </h2>

      <input 
        v-model="title"
        type="text"
        placeholder="Enter Title"
        class="w-full border p-2 rounded mb-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
      />

      <textarea 
        v-model="content"
        placeholder="Enter Content"
        class="w-full border p-2 rounded mb-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
      ></textarea>

      <button 
        v-if="!editMode"
        @click="createPost"
        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition"
      >
        Create
      </button>

      <button 
        v-if="editMode"
        @click="updatePost"
        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition"
      >
        Update
      </button>

      <button 
        v-if="editMode"
        @click="cancelEdit"
        class="ml-2 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded"
      >
        Cancel
      </button>

      <p v-if="message" class="text-green-600 mt-3">
        {{ message }}
      </p>
    </div>

    <!-- POSTS -->
    <div class="max-w-xl mx-auto">
      <h2 class="text-xl font-bold mb-4">📄 All Posts</h2>

      <div 
        v-for="post in posts" 
        :key="post.id"
        class="bg-white p-5 rounded-xl shadow mb-4 hover:shadow-xl transition"
      >
        <h3 class="text-lg font-bold text-blue-600">
          {{ post.title }}
        </h3>

        <p class="text-gray-700 mb-3">
          {{ post.content }}
        </p>

        <button 
          @click="editPost(post)"
          class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded mr-2"
        >
          ✏️ Edit
        </button>

        <button 
          @click="deletePost(post.id)"
          class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded"
        >
          ❌ Delete
        </button>
      </div>
    </div>

  </div>
</template>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      title: '',
      content: '',
      posts: [],
      message: '',
      editMode: false,
      editId: null
    }
  },

  mounted() {
    this.getPosts()
  },

  methods: {

    // GET POSTS
    getPosts() {
      axios.get('http://127.0.0.1:8000/api/posts')
        .then(res => {
          this.posts = res.data
        })
    },

    // CREATE
    createPost() {
      axios.post('http://127.0.0.1:8000/api/posts', {
        title: this.title,
        content: this.content
      })
      .then(() => {
        this.message = "Post Created 🎉"
        this.title = ''
        this.content = ''
        this.getPosts()
      })
    },

    // DELETE
    deletePost(id) {
      axios.delete(`http://127.0.0.1:8000/api/posts/${id}`)
        .then(() => {
          this.message = "Post Deleted ❌"
          this.getPosts()
        })
    },

    // EDIT
    editPost(post) {
      this.title = post.title
      this.content = post.content
      this.editId = post.id
      this.editMode = true
    },

    // UPDATE
    updatePost() {
      axios.put(`http://127.0.0.1:8000/api/posts/${this.editId}`, {
        title: this.title,
        content: this.content
      })
      .then(() => {
        this.message = "Post Updated ✏️"
        this.title = ''
        this.content = ''
        this.editMode = false
        this.getPosts()
      })
    },

    // CANCEL EDIT
    cancelEdit() {
      this.title = ''
      this.content = ''
      this.editMode = false
    }

  }
}
</script>