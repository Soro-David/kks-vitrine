from http.server import BaseHTTPRequestHandler, HTTPServer
import os

TOKEN = os.environ["TRANSFER_TOKEN"]
FILE = r"C:\Users\LENOVO\Documents\@KKS-technologiesWEB\kks-site\public-build.zip"

class Handler(BaseHTTPRequestHandler):
    def do_GET(self):
        if self.path != "/public-build.zip":
            self.send_error(404)
            return
        if self.headers.get("Authorization") != "Bearer " + TOKEN:
            self.send_error(403)
            return
        self.send_response(200)
        self.send_header("Content-Type", "application/zip")
        self.send_header("Content-Length", str(os.path.getsize(FILE)))
        self.end_headers()
        with open(FILE, "rb") as f:
            self.wfile.write(f.read())

HTTPServer(("0.0.0.0", 8765), Handler).serve_forever()
