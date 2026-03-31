<template>
  <div>
    <h1>Create Post 🚀</h1>

    <input v-model="title" placeholder="Title"><br><br>
    <textarea v-model="content" placeholder="Content"></textarea><br><br>

    <button @click="createPost">Create</button>

    <p v-if="message" style="color: green">{{ message }}</p>

    <hr>

    <h2>All Posts</h2>

    <div v-for="post in posts" :key="post.id">
      <h3>{{ post.title }}</h3>
      <p>{{ post.content }}</p>
      <small>User ID: {{ post.user_id }}</small>
      <hr>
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
      message: ''
    }
  },

  mounted() {
    this.getPosts()
  },

  methods: {
    // Get all posts
    getPosts() {
      axios.get('http://127.0.0.1:8000/api/posts')
        .then(res => {
          this.posts = res.data
        })
        .catch(err => {
          console.log("GET ERROR:", err)
        })
    },

    // Create new post
    createPost() {

      if (!this.title || !this.content) {
        alert("Please fill all fields")
        return
      }

      axios.post('http://127.0.0.1:8000/api/posts', {
        title: this.title,
        content: this.content
      })
      .then(res => {
        console.log("SUCCESS:", res.data)

        this.message = "Post Created Successfully 🎉"

        this.title = ''
        this.content = ''

        this.getPosts()
      })
      .catch(err => {
        console.log("POST ERROR:", err)
        alert("Error creating post ❌")
      })
    }
  }
}
</script>
